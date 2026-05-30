<?php

namespace App\Http\Controllers;

use App\Models\ReelScript;
use App\Services\ReelScriptService;
use Illuminate\Http\Request;

class ReelController extends Controller
{
    public function __construct(private ReelScriptService $service) {}

    public function index(Request $request)
    {
        $business = auth()->user()->business;
        $scriptId = $request->get('script');

        $scripts = ReelScript::where('business_id', $business->id)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $active = $scriptId
            ? ReelScript::where('business_id', $business->id)->find($scriptId)
            : $scripts->first();

        return view('reels.index', compact('business', 'scripts', 'active'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'topic' => 'required|string|max:120',
        ]);

        $business = auth()->user()->business;
        $script   = $this->service->generate($business, $request->topic);

        return redirect()
            ->route('reels.index', ['script' => $script->id])
            ->with('success', 'Your Reel script is ready!');
    }
}
