<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\Request;

class AdminBusinessController extends Controller
{
    public function index()
    {
        $businesses = Business::with('user')
            ->withCount(['customers', 'rewards'])
            ->latest()
            ->paginate(20);

        return view('admin.businesses.index', compact('businesses'));
    }

    public function show(Business $business)
    {
        $business->load('user');

        $stats = [
            'total_customers'  => $business->customers()->count(),
            'total_transactions' => $business->transactions()->count(),
            'total_points_issued' => $business->transactions()->where('type', 'earn')->sum('points'),
            'rewards_redeemed' => $business->transactions()->where('type', 'redeem')->count(),
        ];

        $customers          = $business->customers()->latest()->take(10)->get();
        $recentTransactions = $business->transactions()->with('customer')->latest()->take(10)->get();

        return view('admin.businesses.show', compact('business', 'stats', 'customers', 'recentTransactions'));
    }

    public function update(Request $request, Business $business)
    {
        $request->validate(['is_active' => 'required|boolean']);
        $business->update(['is_active' => $request->boolean('is_active')]);

        $status = $business->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Business {$status} successfully.");
    }
}
