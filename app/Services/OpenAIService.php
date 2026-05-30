<?php

namespace App\Services;

use App\Models\Business;
use App\Models\AiSuggestion;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class OpenAIService
{
    private string $model = 'gpt-3.5-turbo';
    private int $maxTokens = 800;

    /**
     * Generate smart suggestions for a business.
     * Called by the scheduler, NOT on every request.
     */
    public function generateSuggestions(Business $business): bool
    {
        $apiKey = $business->openai_api_key ?? config('services.openai.key');

        if (!$apiKey) {
            Log::warning("GrowthLoop: No OpenAI key for business {$business->id}");
            return false;
        }

        try {
            $context = $this->buildBusinessContext($business);
            $prompt  = $this->buildPrompt($context);

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type'  => 'application/json',
            ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model'       => $this->model,
                'max_tokens'  => $this->maxTokens,
                'temperature' => 0.7,
                'messages'    => [
                    [
                        'role'    => 'system',
                        'content' => $this->systemPrompt(),
                    ],
                    [
                        'role'    => 'user',
                        'content' => $prompt,
                    ],
                ],
            ]);

            if ($response->failed()) {
                Log::error("OpenAI API error for business {$business->id}: " . $response->body());
                return false;
            }

            $content = $response->json('choices.0.message.content');
            $parsed  = $this->parseSuggestions($content);

            $this->storeSuggestions($business, $parsed);

            $business->update(['ai_last_run_at' => now()]);

            return true;

        } catch (\Exception $e) {
            Log::error("OpenAI Service Exception for business {$business->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Build context data from business stats.
     */
    private function buildBusinessContext(Business $business): array
    {
        $thirtyDaysAgo = now()->subDays(30);
        $sevenDaysAgo  = now()->subDays(7);

        return [
            'business_name'      => $business->name,
            'category'           => $business->category,
            'total_customers'    => $business->customers()->count(),
            'active_customers'   => $business->customers()->where('last_visit_at', '>=', $thirtyDaysAgo)->count(),
            'inactive_customers' => $business->customers()->where('segment', 'inactive')->count(),
            'vip_customers'      => $business->customers()->where('segment', 'vip')->count(),
            'new_this_week'      => $business->customers()->where('created_at', '>=', $sevenDaysAgo)->count(),
            'total_transactions' => $business->transactions()->count(),
            'points_issued'      => $business->transactions()->where('type', 'earn')->sum('points'),
            'rewards_redeemed'   => $business->transactions()->where('type', 'redeem')->count(),
            'active_rewards'     => $business->rewards()->where('is_active', true)->count(),
        ];
    }

    /**
     * Build the user prompt with business context.
     */
    private function buildPrompt(array $ctx): string
    {
        return <<<PROMPT
Business: {$ctx['business_name']} ({$ctx['category']})

Current Stats:
- Total customers: {$ctx['total_customers']}
- Active customers (last 30 days): {$ctx['active_customers']}
- Inactive customers: {$ctx['inactive_customers']}
- VIP customers: {$ctx['vip_customers']}
- New customers this week: {$ctx['new_this_week']}
- Total points issued: {$ctx['points_issued']}
- Rewards redeemed: {$ctx['rewards_redeemed']}
- Active rewards available: {$ctx['active_rewards']}

Generate exactly 7 suggestions in valid JSON format.
PROMPT;
    }

    /**
     * System prompt that shapes the AI's output style.
     */
    private function systemPrompt(): string
    {
        return <<<SYSTEM
You are a smart growth advisor for local businesses. 
Generate practical, friendly, and specific business suggestions.
Keep tone simple, warm, and actionable — like a trusted business consultant.
Never sound technical or AI-like.

Return ONLY valid JSON (no markdown, no explanation) with this exact structure:
{
  "marketing_ideas": [
    {"title": "Short catchy title", "body": "Friendly 1-2 sentence description of the idea.", "icon": "💡"},
    {"title": "...", "body": "...", "icon": "..."},
    {"title": "...", "body": "...", "icon": "..."}
  ],
  "offer_suggestions": [
    {"title": "Short offer title", "body": "Clear description of the offer and why it works.", "icon": "🎁"},
    {"title": "...", "body": "...", "icon": "..."}
  ],
  "reactivation_messages": [
    {"title": "Win-back idea title", "body": "Simple message idea to bring inactive customers back.", "icon": "💌"},
    {"title": "...", "body": "...", "icon": "..."}
  ]
}
SYSTEM;
    }

    /**
     * Parse the JSON response from OpenAI.
     */
    private function parseSuggestions(string $content): array
    {
        // Strip any accidental markdown fences
        $clean = preg_replace('/```(json)?/i', '', $content);
        $clean = trim($clean);

        $data = json_decode($clean, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::warning("OpenAI response JSON parse error: " . json_last_error_msg());
            return [];
        }

        return $data;
    }

    /**
     * Store parsed suggestions in the database.
     */
    private function storeSuggestions(Business $business, array $parsed): void
    {
        if (empty($parsed)) return;

        // Remove old undismissed suggestions before inserting fresh ones
        $business->aiSuggestions()
            ->where('is_dismissed', false)
            ->where('is_implemented', false)
            ->delete();

        $now = now();

        $typeMap = [
            'marketing_ideas'       => 'marketing_idea',
            'offer_suggestions'     => 'offer_suggestion',
            'reactivation_messages' => 'reactivation_message',
        ];

        foreach ($typeMap as $key => $type) {
            $items = $parsed[$key] ?? [];
            foreach ($items as $item) {
                AiSuggestion::create([
                    'business_id'  => $business->id,
                    'type'         => $type,
                    'title'        => $item['title'] ?? 'Suggestion',
                    'body'         => $item['body'] ?? '',
                    'icon'         => $item['icon'] ?? '💡',
                    'generated_at' => $now,
                ]);
            }
        }
    }

    /**
     * Fallback suggestions when AI is not configured.
     */
    public static function getFallbackSuggestions(Business $business): array
    {
        $category = $business->category;

        $suggestions = [
            'cafe' => [
                ['type' => 'marketing_idea',    'icon' => '☕', 'title' => 'Weekend Bundle Offer', 'body' => 'Create a coffee + pastry bundle deal for weekends. Bundle deals increase average order value by 30%.'],
                ['type' => 'marketing_idea',    'icon' => '📸', 'title' => 'Instagram Check-in Reward', 'body' => 'Offer bonus points to customers who tag your café on Instagram. User content is free marketing.'],
                ['type' => 'marketing_idea',    'icon' => '👥', 'title' => 'Bring-a-Friend Campaign', 'body' => 'Give both customer and friend 50 bonus points when they visit together for the first time.'],
                ['type' => 'offer_suggestion',  'icon' => '🎁', 'title' => 'Free Pastry After 5 Visits', 'body' => 'Reward loyalty with a free pastry on every 5th visit. Simple, clear, motivating.'],
                ['type' => 'offer_suggestion',  'icon' => '⏰', 'title' => 'Happy Hour Special', 'body' => 'Double points between 2–4pm — your slowest hours. Drive traffic when you need it most.'],
                ['type' => 'reactivation_message', 'icon' => '💌', 'title' => 'We Miss You Discount', 'body' => 'Send customers who haven\'t visited in 14+ days a 15% discount code. A small incentive goes a long way.'],
                ['type' => 'reactivation_message', 'icon' => '🎂', 'title' => 'Birthday Surprise', 'body' => 'Wish customers a happy birthday with a free drink offer. Personal touches build loyalty.'],
            ],
            'restaurant' => [
                ['type' => 'marketing_idea',    'icon' => '🍽️', 'title' => 'Family Meal Deal', 'body' => 'Create a family bundle for 4 people at a special price. Family visits mean larger checks.'],
                ['type' => 'marketing_idea',    'icon' => '📅', 'title' => 'Loyalty Tuesday', 'body' => 'Make Tuesdays double-points day. Turn your slowest day into your busiest.'],
                ['type' => 'marketing_idea',    'icon' => '⭐', 'title' => 'Chef\'s Special VIP Early Access', 'body' => 'Let VIP customers try the weekly chef\'s special a day early. Exclusivity builds VIP loyalty.'],
                ['type' => 'offer_suggestion',  'icon' => '🥂', 'title' => 'Free Dessert at 200 Points', 'body' => 'Add a free dessert reward at 200 points. Sweet finish = happy customers + return visits.'],
                ['type' => 'offer_suggestion',  'icon' => '🎁', 'title' => 'Refer & Dine', 'body' => 'Give 100 points for every new customer a regular refers. Word of mouth is your best marketer.'],
                ['type' => 'reactivation_message', 'icon' => '💌', 'title' => 'Exclusive Comeback Offer', 'body' => 'Offer inactive customers a complimentary appetizer on their next visit. Low cost, high impact.'],
                ['type' => 'reactivation_message', 'icon' => '🌟', 'title' => 'VIP Upgrade Notice', 'body' => 'Tell near-VIP customers how many more visits they need to unlock VIP status. Progress motivates.'],
            ],
        ];

        return $suggestions[$category] ?? $suggestions['cafe'];
    }
}
