<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $business  = auth()->user()->business;
        $campaigns = Campaign::where('business_id', $business->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total'     => $campaigns->count(),
            'active'    => $campaigns->where('status', 'active')->count(),
            'draft'     => $campaigns->where('status', 'draft')->count(),
            'completed' => $campaigns->where('status', 'completed')->count(),
        ];

        return view('campaigns.index', compact('campaigns', 'business', 'stats'));
    }

    public function create()
    {
        $business = auth()->user()->business;
        return view('campaigns.create', compact('business'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:120',
            'message'        => 'required|string|max:600',
            'target_segment' => 'required|in:all,active,inactive,vip',
            'type'           => 'required|in:offer,reactivation,vip,announcement',
            'starts_at'      => 'nullable|date',
            'ends_at'        => 'nullable|date|after_or_equal:starts_at',
        ]);

        $business   = auth()->user()->business;
        $reachCount = match($validated['target_segment']) {
            'all'      => $business->customers()->count(),
            'active'   => $business->customers()->where('segment', 'active')->count(),
            'inactive' => $business->customers()->where('segment', 'inactive')->count(),
            'vip'      => $business->customers()->where('segment', 'vip')->count(),
            default    => 0,
        };

        Campaign::create([
            'business_id'    => $business->id,
            'name'           => $validated['name'],
            'message'        => $validated['message'],
            'target_segment' => $validated['target_segment'],
            'type'           => $validated['type'],
            'status'         => 'active',
            'starts_at'      => $validated['starts_at'] ?? null,
            'ends_at'        => $validated['ends_at'] ?? null,
            'reach_count'    => $reachCount,
        ]);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign launched successfully!');
    }

    public function show(Campaign $campaign)
    {
        abort_if($campaign->business_id !== auth()->user()->business->id, 403);
        return view('campaigns.show', compact('campaign'));
    }

    public function updateStatus(Request $request, Campaign $campaign)
    {
        abort_if($campaign->business_id !== auth()->user()->business->id, 403);

        $request->validate(['status' => 'required|in:draft,active,completed']);
        $campaign->update(['status' => $request->status]);

        return back()->with('success', 'Campaign status updated.');
    }

    public function destroy(Campaign $campaign)
    {
        abort_if($campaign->business_id !== auth()->user()->business->id, 403);
        $campaign->delete();

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign deleted.');
    }
}
