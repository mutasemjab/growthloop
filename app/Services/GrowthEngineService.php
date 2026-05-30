<?php

namespace App\Services;

use App\Models\Business;
use App\Models\GrowthPlan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class GrowthEngineService
{
    private string $model     = 'gpt-3.5-turbo';
    private int    $maxTokens = 1200;

    /**
     * Return this week's plan from cache/DB, or generate a fresh one.
     */
    public function getOrGeneratePlan(Business $business): ?GrowthPlan
    {
        $weekKey  = now()->format('Y-\WW');
        $cacheKey = "growthloop.growth.{$business->id}.{$weekKey}";

        if ($planId = Cache::get($cacheKey)) {
            $plan = GrowthPlan::find($planId);
            if ($plan) return $plan;
        }

        $plan = GrowthPlan::where('business_id', $business->id)
            ->where('week_key', $weekKey)
            ->latest()
            ->first();

        if ($plan) {
            Cache::put($cacheKey, $plan->id, now()->endOfWeek());
            return $plan;
        }

        return $this->generate($business);
    }

    /**
     * Force-generate a fresh plan regardless of cache.
     */
    public function generate(Business $business): ?GrowthPlan
    {
        $weekKey = now()->format('Y-\WW');
        $apiKey  = $business->openai_api_key ?? config('services.openai.key');

        if (!$apiKey) {
            return $this->storeFallback($business, $weekKey);
        }

        try {
            $context  = $this->buildContext($business);
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type'  => 'application/json',
            ])->timeout(45)->post('https://api.openai.com/v1/chat/completions', [
                'model'       => $this->model,
                'max_tokens'  => $this->maxTokens,
                'temperature' => 0.8,
                'messages'    => [
                    ['role' => 'system', 'content' => $this->systemPrompt()],
                    ['role' => 'user',   'content' => $this->buildPrompt($context)],
                ],
            ]);

            if ($response->failed()) {
                Log::error("GrowthEngineService API error [{$business->id}]: " . $response->body());
                return $this->storeFallback($business, $weekKey);
            }

            $raw  = $response->json('choices.0.message.content');
            $data = $this->parseResponse($raw);

            if (empty($data)) {
                return $this->storeFallback($business, $weekKey);
            }

            return $this->storePlan($business, $weekKey, $data);

        } catch (\Exception $e) {
            Log::error("GrowthEngineService exception [{$business->id}]: " . $e->getMessage());
            return $this->storeFallback($business, $weekKey);
        }
    }

    // ─── Private helpers ──────────────────────────────────────────────────────

    private function buildContext(Business $business): array
    {
        return [
            'business_name'      => $business->name,
            'category'           => $business->category,
            'total_customers'    => $business->customers()->count(),
            'active_customers'   => $business->customers()->where('last_visit_at', '>=', now()->subDays(30))->count(),
            'inactive_customers' => $business->customers()->where('segment', 'inactive')->count(),
            'vip_customers'      => $business->customers()->where('segment', 'vip')->count(),
            'new_this_week'      => $business->customers()->where('created_at', '>=', now()->subDays(7))->count(),
            'rewards_redeemed'   => $business->transactions()->where('type', 'redeem')->count(),
        ];
    }

    private function buildPrompt(array $ctx): string
    {
        return <<<PROMPT
Business: {$ctx['business_name']} ({$ctx['category']})

Current Stats:
- Total customers: {$ctx['total_customers']}
- Active (last 30 days): {$ctx['active_customers']}
- Inactive: {$ctx['inactive_customers']}
- VIP: {$ctx['vip_customers']}
- New this week: {$ctx['new_this_week']}
- Rewards redeemed total: {$ctx['rewards_redeemed']}

Generate a weekly growth plan with exactly the JSON structure specified.
PROMPT;
    }

    private function systemPrompt(): string
    {
        return <<<'SYSTEM'
You are a friendly growth advisor for local businesses. Write practical, specific, actionable advice.
Keep tone warm and simple — like a trusted business friend, never technical or AI-sounding.

Return ONLY valid JSON (no markdown, no explanation):
{
  "week_summary": "One encouraging sentence about this week's focus.",
  "marketing_ideas": [
    {"title": "Short title", "body": "1-2 sentences. What to do and why.", "icon": "💡", "impact": "high"},
    {"title": "...", "body": "...", "icon": "...", "impact": "medium"},
    {"title": "...", "body": "...", "icon": "...", "impact": "medium"}
  ],
  "promotional_offers": [
    {"title": "Offer title", "body": "Clear description of the offer.", "icon": "🎁", "discount": "15%"},
    {"title": "...", "body": "...", "icon": "...", "discount": "..."}
  ],
  "reactivation_messages": [
    {"title": "Win-back title", "body": "Ready-to-send message for inactive customers.", "icon": "💌", "target": "inactive"},
    {"title": "...", "body": "...", "icon": "...", "target": "..."}
  ],
  "weekly_strategy": {
    "title": "This Week's Focus",
    "body": "2-3 sentence strategy — what to prioritize and why.",
    "icon": "🎯",
    "steps": ["Action step 1", "Action step 2", "Action step 3"]
  }
}
SYSTEM;
    }

    private function parseResponse(string $content): array
    {
        $clean = trim(preg_replace('/```(json)?/i', '', $content));
        $data  = json_decode($clean, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::warning('GrowthEngineService JSON parse error: ' . json_last_error_msg());
            return [];
        }

        return $data;
    }

    private function storePlan(Business $business, string $weekKey, array $data): GrowthPlan
    {
        GrowthPlan::where('business_id', $business->id)
            ->where('week_key', $weekKey)
            ->delete();

        $plan = GrowthPlan::create([
            'business_id' => $business->id,
            'week_key'    => $weekKey,
            'json_data'   => $data,
        ]);

        Cache::put("growthloop.growth.{$business->id}.{$weekKey}", $plan->id, now()->endOfWeek());

        return $plan;
    }

    private function storeFallback(Business $business, string $weekKey): GrowthPlan
    {
        $existing = GrowthPlan::where('business_id', $business->id)
            ->where('week_key', $weekKey)
            ->first();

        if ($existing) return $existing;

        return $this->storePlan($business, $weekKey, $this->fallbackData($business));
    }

    private function fallbackData(Business $business): array
    {
        $name = $business->name;

        return [
            'week_summary' => "This week focus on bringing customers back and rewarding your most loyal regulars at {$name}.",
            'marketing_ideas' => [
                ['title' => 'Double Points Day', 'body' => 'Pick your slowest weekday and offer double points all day. Turn a quiet day into your best performing one.', 'icon' => '⭐', 'impact' => 'high'],
                ['title' => 'Bring-a-Friend Bonus', 'body' => 'Give 50 bonus points to any customer who brings a new friend. Word-of-mouth is your cheapest and most powerful marketing.', 'icon' => '👥', 'impact' => 'high'],
                ['title' => 'Birthday Month Reward', 'body' => 'Offer a surprise reward to customers in their birthday month. Personal touches turn regulars into lifelong fans.', 'icon' => '🎂', 'impact' => 'medium'],
            ],
            'promotional_offers' => [
                ['title' => 'Welcome Back Special', 'body' => 'Run a "We Miss You" offer for customers not seen in 2+ weeks. Give them 30 bonus points just for walking in.', 'icon' => '🎁', 'discount' => '30 Bonus Points'],
                ['title' => 'Happy Hour Loyalty Boost', 'body' => 'Triple points during your two slowest hours of the day. Drive traffic exactly when you need it most.', 'icon' => '⏰', 'discount' => '3× Points'],
            ],
            'reactivation_messages' => [
                ['title' => 'We Miss You Message', 'body' => "Hey [Name]! We haven't seen you in a while and we miss you. Pop in this week and we'll give you 30 bonus points — just because. See you soon! 💚", 'icon' => '💌', 'target' => 'inactive'],
                ['title' => 'Almost VIP Nudge', 'body' => "Hey [Name]! You're so close to VIP status at {$name}. Just a couple more visits and you'll unlock exclusive rewards. Don't let it slip away! 👑", 'icon' => '👑', 'target' => 'near_vip'],
            ],
            'weekly_strategy' => [
                'title' => "This Week's Focus",
                'body'  => "Focus on two wins: re-engage customers who haven't visited in 14+ days, and reward the regulars who are close to their next loyalty milestone. Small, consistent actions compound into big loyalty results.",
                'icon'  => '🎯',
                'steps' => [
                    'Identify your top 10 inactive customers and personally reach out',
                    'Launch double points on your slowest day this week',
                    'Find customers within 10 points of a reward and give them a nudge',
                ],
            ],
        ];
    }
}
