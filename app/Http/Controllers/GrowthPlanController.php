<?php

namespace App\Http\Controllers;

use App\Models\GrowthPlan;
use App\Services\GrowthEngineService;
use Illuminate\Http\Request;

class GrowthPlanController extends Controller
{
    public function __construct(private GrowthEngineService $engine) {}

    public function index()
    {
        $business = auth()->user()->business;
        $plan     = GrowthPlan::where('business_id', $business->id)->latest()->first();

        return view('growth.index', compact('plan', 'business'));
    }

    public function generate(Request $request)
    {
        $business = auth()->user()->business;
        $plan     = $this->engine->generate($business);

        if ($plan) {
            return redirect()->route('growth.index')->with('success', 'Your new Growth Plan is ready!');
        }

        return redirect()->route('growth.index')->with('error', 'Could not generate plan right now. Please try again in a moment.');
    }
}
