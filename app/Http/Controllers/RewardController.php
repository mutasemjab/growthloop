<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function index(Request $request)
    {
        $business = $request->user()->business;
        $rewards  = $business->rewards()->latest()->get();
        return view('rewards.index', compact('business', 'rewards'));
    }

    public function store(Request $request)
    {
        $business  = $request->user()->business;
        $validated = $request->validate([
            'name'            => 'required|string|max:100',
            'description'     => 'nullable|string|max:300',
            'type'            => 'required|in:discount,free_item,upgrade',
            'points_required' => 'required|integer|min:1',
            'discount_value'  => 'nullable|numeric|min:0',
            'discount_type'   => 'nullable|in:percentage,fixed',
        ]);

        $business->rewards()->create($validated);
        return back()->with('success', 'Reward created!');
    }

    public function toggle(Request $request, Reward $reward)
    {
        $this->authorize('update', $reward);
        $reward->update(['is_active' => !$reward->is_active]);
        return back()->with('success', 'Reward status updated!');
    }

    public function destroy(Request $request, Reward $reward)
    {
        $this->authorize('delete', $reward);
        $reward->delete();
        return back()->with('success', 'Reward removed!');
    }
}
