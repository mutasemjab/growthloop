<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiSuggestion;
use App\Models\Business;
use App\Services\OpenAIService;

class AdminSuggestionsController extends Controller
{
    public function __construct(private OpenAIService $openAIService) {}

    public function index()
    {
        $suggestions = AiSuggestion::with('business')
            ->latest()
            ->paginate(30);

        $businesses = Business::orderBy('name')->get(['id', 'name', 'openai_api_key']);

        return view('admin.suggestions.index', compact('suggestions', 'businesses'));
    }

    public function generate(Business $business)
    {
        if (!$business->openai_api_key) {
            return back()->with('error', "{$business->name} has no OpenAI API key configured.");
        }

        $success = $this->openAIService->generateSuggestions($business);

        if ($success) {
            return back()->with('success', "Suggestions generated for {$business->name}!");
        }

        return back()->with('error', "Failed to generate suggestions for {$business->name}.");
    }
}
