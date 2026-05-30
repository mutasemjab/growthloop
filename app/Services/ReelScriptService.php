<?php

namespace App\Services;

use App\Models\Business;
use App\Models\ReelScript;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ReelScriptService
{
    private string $model     = 'gpt-3.5-turbo';
    private int    $maxTokens = 1000;

    public function generate(Business $business, string $topic): ReelScript
    {
        $apiKey = $business->openai_api_key ?? config('services.openai.key');

        if (!$apiKey) {
            return $this->storeFallback($business, $topic);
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
                    ['role' => 'system', 'content' => $this->systemPrompt()],
                    ['role' => 'user',   'content' => $this->buildPrompt($business, $topic)],
                ],
            ]);

            if ($response->failed()) {
                Log::error("ReelScriptService API error [{$business->id}]: " . $response->body());
                return $this->storeFallback($business, $topic);
            }

            $raw  = $response->json('choices.0.message.content');
            $data = $this->parseResponse($raw);

            if (empty($data)) {
                return $this->storeFallback($business, $topic);
            }

            return ReelScript::create([
                'business_id' => $business->id,
                'topic'       => $topic,
                'json_data'   => $data,
            ]);

        } catch (\Exception $e) {
            Log::error("ReelScriptService exception [{$business->id}]: " . $e->getMessage());
            return $this->storeFallback($business, $topic);
        }
    }

    // ─── Private helpers ──────────────────────────────────────────────────────

    private function systemPrompt(): string
    {
        return <<<'SYSTEM'
You are a social media strategist for local businesses.
Create engaging 30-second Reel / TikTok scripts that showcase local businesses authentically.
Hooks must be punchy (≤5 words). Scenes should be easy to film on a phone.
Hashtags: mix niche and popular. Return ONLY valid JSON, no markdown.
SYSTEM;
    }

    private function buildPrompt(Business $business, string $topic): string
    {
        return <<<PROMPT
Business: {$business->name} ({$business->category})
Reel topic: {$topic}

Create a 30-second reel script. Return JSON:
{
  "hook": "First 3-second hook (≤5 words)",
  "scenes": [
    {"number": 1, "description": "What to film", "text_overlay": "On-screen text", "duration": "5 sec"},
    {"number": 2, "description": "What to film", "text_overlay": "On-screen text", "duration": "8 sec"},
    {"number": 3, "description": "What to film", "text_overlay": "On-screen text", "duration": "7 sec"},
    {"number": 4, "description": "What to film", "text_overlay": "On-screen text", "duration": "10 sec"}
  ],
  "caption": "Instagram/TikTok caption (include 1-2 emojis, 2-3 lines)",
  "hashtags": ["tag1","tag2","tag3","tag4","tag5","tag6","tag7","tag8"],
  "cta": "Call to action text for the final screen"
}
PROMPT;
    }

    private function parseResponse(string $content): array
    {
        $clean = trim(preg_replace('/```(json)?/i', '', $content));
        $data  = json_decode($clean, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::warning('ReelScriptService JSON parse error: ' . json_last_error_msg());
            return [];
        }

        return $data;
    }

    private function storeFallback(Business $business, string $topic): ReelScript
    {
        return ReelScript::create([
            'business_id' => $business->id,
            'topic'       => $topic,
            'json_data'   => $this->fallbackData($business, $topic),
        ]);
    }

    private function fallbackData(Business $business, string $topic): array
    {
        $name  = $business->name;
        $emoji = ['cafe' => '☕', 'restaurant' => '🍽️', 'salon' => '💅', 'gym' => '💪'][$business->category] ?? '⭐';

        return [
            'hook'   => 'Stop losing customers forever',
            'scenes' => [
                ['number' => 1, 'description' => "Film your storefront or most photogenic spot", 'text_overlay' => "Welcome to {$name} {$emoji}", 'duration' => '4 sec'],
                ['number' => 2, 'description' => "Show a customer scanning the loyalty QR code", 'text_overlay' => 'Scan. Earn points. Every visit.', 'duration' => '8 sec'],
                ['number' => 3, 'description' => "Show the customer portal screen with points balance", 'text_overlay' => 'Track your rewards instantly', 'duration' => '8 sec'],
                ['number' => 4, 'description' => "Show a happy customer receiving or claiming a reward", 'text_overlay' => "Free rewards for loyal customers {$emoji}", 'duration' => '10 sec'],
            ],
            'caption'  => "{$emoji} Did you know visiting {$name} earns you real rewards?\n\nEvery visit = points. Points = free stuff.\n\nStart earning on your next visit! 🎁",
            'hashtags' => ['loyalty', 'localBusiness', 'rewards', $business->category, 'freeRewards', 'customerLove', 'smallBusiness', 'earnPoints'],
            'cta'      => "Scan our QR code next time you visit and start earning!",
        ];
    }
}
