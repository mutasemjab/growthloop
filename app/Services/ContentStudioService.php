<?php

namespace App\Services;

use App\Models\Business;
use App\Models\ContentGeneration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContentStudioService
{
    private string $model     = 'gpt-3.5-turbo';
    private int    $maxTokens = 1500;

    public function generate(Business $business, string $type, string $goal, string $tone): ContentGeneration
    {
        $apiKey = $business->openai_api_key ?? config('services.openai.key');

        if (!$apiKey) {
            return $this->storeFallback($business, $type, $goal, $tone);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type'  => 'application/json',
            ])->timeout(45)->post('https://api.openai.com/v1/chat/completions', [
                'model'       => $this->model,
                'max_tokens'  => $this->maxTokens,
                'temperature' => 0.9,
                'messages'    => [
                    ['role' => 'system', 'content' => $this->systemPrompt($type)],
                    ['role' => 'user',   'content' => $this->buildPrompt($business, $type, $goal, $tone)],
                ],
            ]);

            if ($response->failed()) {
                Log::error("ContentStudioService API error [{$business->id}]: " . $response->body());
                return $this->storeFallback($business, $type, $goal, $tone);
            }

            $raw  = $response->json('choices.0.message.content');
            $data = $this->parseResponse($raw);

            if (empty($data)) {
                return $this->storeFallback($business, $type, $goal, $tone);
            }

            return ContentGeneration::create([
                'business_id' => $business->id,
                'type'        => $type,
                'goal'        => $goal,
                'tone'        => $tone,
                'json_data'   => $data,
            ]);

        } catch (\Exception $e) {
            Log::error("ContentStudioService exception [{$business->id}]: " . $e->getMessage());
            return $this->storeFallback($business, $type, $goal, $tone);
        }
    }

    // ─── Private helpers ──────────────────────────────────────────────────────

    private function systemPrompt(string $type): string
    {
        $focus = match($type) {
            'stories'    => 'short punchy social media story ideas (max 15 words per text element)',
            'promotions' => 'clear, persuasive promotional messages ready to post or send',
            default      => 'engaging social media captions that feel authentic and not salesy',
        };

        return <<<SYSTEM
You are a marketing copywriter for local businesses.
Write {$focus}. Use simple language. Every line should make someone want to visit or share.
Return ONLY valid JSON with no markdown or explanation.
SYSTEM;
    }

    private function buildPrompt(Business $business, string $type, string $goal, string $tone): string
    {
        $toneDesc = match($tone) {
            'premium' => 'upscale, sophisticated, exclusivity-focused',
            'urgent'  => 'limited-time, urgency-driven, creates FOMO',
            default   => 'warm, friendly, conversational',
        };

        $goalDesc = match($goal) {
            'promote_offer'    => 'promote a special offer or discount',
            'bring_customers'  => 'bring back customers who haven\'t visited recently',
            'increase_visits'  => 'increase how often customers visit',
            default            => 'boost sales and customer engagement',
        };

        if ($type === 'posts') {
            return <<<PROMPT
Business: {$business->name} ({$business->category})
Goal: {$goalDesc}
Tone: {$toneDesc}

Write 5 social media captions (Instagram/Facebook). Each: 2-4 lines, 1 emoji, soft CTA at end.

Return JSON:
{
  "posts": [
    {"caption": "Full caption text", "platform": "Instagram", "emoji": "☕"},
    {"caption": "...", "platform": "Facebook", "emoji": "..."},
    {"caption": "...", "platform": "Instagram", "emoji": "..."},
    {"caption": "...", "platform": "Instagram", "emoji": "..."},
    {"caption": "...", "platform": "Facebook", "emoji": "..."}
  ]
}
PROMPT;
        }

        if ($type === 'stories') {
            return <<<PROMPT
Business: {$business->name} ({$business->category})
Goal: {$goalDesc}
Tone: {$toneDesc}

Write 3 story ideas. Each has: hook (bold headline ≤6 words), message (1-2 lines), CTA text, emoji.

Return JSON:
{
  "stories": [
    {"hook": "Short hook", "message": "Brief supporting message", "cta": "Visit us today", "emoji": "🔥"},
    {"hook": "...", "message": "...", "cta": "...", "emoji": "..."},
    {"hook": "...", "message": "...", "cta": "...", "emoji": "..."}
  ]
}
PROMPT;
        }

        // promotions
        return <<<PROMPT
Business: {$business->name} ({$business->category})
Goal: {$goalDesc}
Tone: {$toneDesc}

Write 2 promotional messages (ready to post/send as SMS or social) and 1 announcement.

Return JSON:
{
  "promotions": [
    {"title": "Offer title", "message": "Full promotional text ready to use", "type": "social", "emoji": "🎁"},
    {"title": "...", "message": "...", "type": "sms", "emoji": "..."}
  ],
  "announcement": {
    "title": "Announcement title",
    "message": "Full announcement text",
    "emoji": "📢"
  }
}
PROMPT;
    }

    private function parseResponse(string $content): array
    {
        $clean = trim(preg_replace('/```(json)?/i', '', $content));
        $data  = json_decode($clean, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::warning('ContentStudioService JSON parse error: ' . json_last_error_msg());
            return [];
        }

        return $data;
    }

    private function storeFallback(Business $business, string $type, string $goal, string $tone): ContentGeneration
    {
        return ContentGeneration::create([
            'business_id' => $business->id,
            'type'        => $type,
            'goal'        => $goal,
            'tone'        => $tone,
            'json_data'   => $this->fallbackData($business, $type),
        ]);
    }

    private function fallbackData(Business $business, string $type): array
    {
        $name = $business->name;

        if ($type === 'posts') {
            return ['posts' => [
                ['caption' => "✨ Every visit counts at {$name}! Earn points with every purchase and unlock amazing rewards. Your next reward is closer than you think. Come see us!", 'platform' => 'Instagram', 'emoji' => '✨'],
                ['caption' => "☕ Good vibes, great rewards. Join our loyalty program at {$name} and earn points on every single visit. Drop by today!", 'platform' => 'Instagram', 'emoji' => '☕'],
                ['caption' => "🎁 Loyal customers deserve the best! At {$name} we reward every visit. Check your points — you might be one visit away from a free reward!", 'platform' => 'Facebook', 'emoji' => '🎁'],
                ['caption' => "📍 Your favorite spot just got even better. {$name} loyalty members earn points every visit. Come say hi and start earning today!", 'platform' => 'Instagram', 'emoji' => '📍'],
                ['caption' => "🌟 We appreciate YOU! As a {$name} regular, you earn rewards just for showing up. That's our way of saying thank you. See you soon!", 'platform' => 'Facebook', 'emoji' => '🌟'],
            ]];
        }

        if ($type === 'stories') {
            return ['stories' => [
                ['hook' => 'Earn Points Every Visit', 'message' => "Join {$name}'s loyalty program — free to join, rewarding every time.", 'cta' => 'Scan our QR code today', 'emoji' => '⭐'],
                ['hook' => 'Your Reward is Waiting', 'message' => 'Check your points balance — you might already have a reward ready to claim!', 'cta' => 'Come in and claim it', 'emoji' => '🎁'],
                ['hook' => 'We Miss You!', 'message' => "Haven't seen you lately? Come back to {$name} this week for bonus points.", 'cta' => 'Visit us this week', 'emoji' => '💌'],
            ]];
        }

        return [
            'promotions' => [
                ['title' => 'Double Points This Week', 'message' => "🎉 This week only — visit {$name} and earn DOUBLE points on every purchase! Every check-in counts twice. Don't miss out — offer ends Sunday!", 'type' => 'social', 'emoji' => '🎉'],
                ['title' => 'We Miss You Offer', 'message' => "💌 Hey! It's been a while. Come back to {$name} this week and get 30 bonus points on us. No strings attached — just our way of saying we miss you!", 'type' => 'sms', 'emoji' => '💌'],
            ],
            'announcement' => [
                'title'   => 'New Rewards Available',
                'message' => "📢 Exciting news from {$name}! We've just added new rewards for our loyalty members. Scan our QR code on your next visit to check what's waiting for you. You're going to love it!",
                'emoji'   => '📢',
            ],
        ];
    }
}
