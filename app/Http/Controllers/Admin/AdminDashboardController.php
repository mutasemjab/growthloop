<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_businesses'      => Business::count(),
            'total_customers'       => Customer::count(),
            'total_transactions'    => Transaction::count(),
            'total_points_issued'   => Transaction::where('type', 'earn')->sum('points'),
            'new_businesses_week'   => Business::where('created_at', '>=', now()->subWeek())->count(),
            'new_businesses_month'  => Business::where('created_at', '>=', now()->subMonth())->count(),
        ];

        $recentBusinesses = Business::with('user')
            ->withCount('customers')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBusinesses'));
    }
}
