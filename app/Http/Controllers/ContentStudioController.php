<?php

namespace App\Http\Controllers;

use App\Models\ContentGeneration;
use App\Services\ContentStudioService;
use Illuminate\Http\Request;

class ContentStudioController extends Controller
{
    public function __construct(private ContentStudioService $studio) {}

    public function index(Request $request)
    {
        $business = auth()->user()->business;
        $tab      = $request->get('tab', 'posts');
        $genId    = $request->get('gen');

        $latest = ContentGeneration::where('business_id', $business->id)
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get()
            ->groupBy('type');

        $active = $genId
            ? ContentGeneration::where('business_id', $business->id)->find($genId)
            : ($latest->get($tab)?->first() ?? null);

        return view('content-studio.index', compact('business', 'latest', 'tab', 'active'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'type' => 'required|in:posts,stories,promotions',
            'goal' => 'required|in:increase_sales,promote_offer,bring_customers,increase_visits',
            'tone' => 'required|in:friendly,premium,urgent',
        ]);

        $business   = auth()->user()->business;
        $generation = $this->studio->generate(
            $business,
            $request->type,
            $request->goal,
            $request->tone
        );

        return redirect()
            ->route('content.index', ['tab' => $request->type, 'gen' => $generation->id])
            ->with('success', 'Your content is ready! Copy anything you love below.');
    }
}
