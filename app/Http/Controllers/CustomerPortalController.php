<?php

namespace App\Http\Controllers;

use App\Models\Customer;

class CustomerPortalController extends Controller
{
    public function show(string $token)
    {
        $customer = Customer::where('qr_token', $token)->firstOrFail();
        $business = $customer->business;

        $recentVisits = $customer->transactions()
            ->where('type', 'earn')
            ->latest()
            ->take(5)
            ->get();

        $availableRewards = $business->rewards()
            ->where('is_active', true)
            ->orderBy('points_required')
            ->get();

        $nextReward = $availableRewards
            ->where('points_required', '>', $customer->total_points)
            ->first();

        $pointsToNext = $nextReward
            ? $nextReward->points_required - $customer->total_points
            : 0;

        $progressPercent = $nextReward && $nextReward->points_required > 0
            ? min(100, (int) round(($customer->total_points / $nextReward->points_required) * 100))
            : 100;

        return view('customer.portal', compact(
            'customer', 'business', 'recentVisits',
            'availableRewards', 'nextReward', 'pointsToNext', 'progressPercent'
        ));
    }
}
