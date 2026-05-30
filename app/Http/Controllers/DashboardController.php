<?php

namespace App\Http\Controllers;

use App\Services\LoyaltyService;
use App\Services\OpenAIService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private LoyaltyService $loyaltyService) {}

    public function index(Request $request)
    {
        $business  = $request->user()->business;
        $analytics = $this->loyaltyService->getAnalytics($business);

        $suggestions = $business->aiSuggestions()
            ->active()
            ->latest('generated_at')
            ->take(6)
            ->get();

        if ($suggestions->isEmpty()) {
            $fallback    = OpenAIService::getFallbackSuggestions($business);
            $suggestions = collect($fallback)->map(fn($s) => (object) $s);
        }

        return view('dashboard.index', compact('business', 'analytics', 'suggestions'));
    }
}
