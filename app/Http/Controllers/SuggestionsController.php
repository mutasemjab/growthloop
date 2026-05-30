<?php

namespace App\Http\Controllers;

use App\Models\AiSuggestion;
use App\Services\OpenAIService;
use Illuminate\Http\Request;

class SuggestionsController extends Controller
{
    public function __construct(private OpenAIService $openAIService) {}

    public function index(Request $request)
    {
        $business = $request->user()->business;

        $suggestions = $business->aiSuggestions()
            ->active()
            ->latest('generated_at')
            ->get()
            ->groupBy('type');

        $implemented = $business->aiSuggestions()
            ->where('is_implemented', true)
            ->count();

        $useFallback = $suggestions->isEmpty();
        if ($useFallback) {
            $fallback    = OpenAIService::getFallbackSuggestions($business);
            $suggestions = collect($fallback)->groupBy('type')
                ->map(fn($items) => $items->map(fn($s) => (object) $s));
        }

        return view('suggestions.index', compact('business', 'suggestions', 'implemented', 'useFallback'));
    }

    public function dismiss(Request $request, AiSuggestion $suggestion)
    {
        $this->authorize('update', $suggestion);
        $suggestion->update(['is_dismissed' => true]);
        return back()->with('success', 'Suggestion dismissed.');
    }

    public function implement(Request $request, AiSuggestion $suggestion)
    {
        $this->authorize('update', $suggestion);
        $suggestion->update(['is_implemented' => true]);
        return back()->with('success', '✅ Marked as implemented!');
    }

    public function refresh(Request $request)
    {
        $business = $request->user()->business;

        if ($business->ai_last_run_at && $business->ai_last_run_at->diffInHours(now()) < 24) {
            return back()->with('error', 'Suggestions were just refreshed. Check back tomorrow!');
        }

        $success = $this->openAIService->generateSuggestions($business);

        return back()->with(
            $success ? 'success' : 'error',
            $success ? '✨ Fresh suggestions generated!' : 'Could not generate suggestions. Check your API key in Settings.'
        );
    }
}
