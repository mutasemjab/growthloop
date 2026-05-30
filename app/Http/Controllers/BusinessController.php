<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\QrCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BusinessController extends Controller
{
    public function create()
    {
        if (Auth::user()->business) {
            return redirect()->route('dashboard');
        }
        return view('business.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:100',
            'category'            => 'required|in:cafe,restaurant,salon,gym',
            'phone'               => 'nullable|string|max:30',
            'address'             => 'nullable|string|max:200',
            'city'                => 'nullable|string|max:100',
            'points_per_purchase' => 'nullable|integer|min:1|max:100',
            'points_to_reward'    => 'nullable|integer|min:10|max:10000',
        ]);

        $business = Business::create([
            ...$validated,
            'user_id'             => Auth::id(),
            'slug'                => Business::generateSlug($validated['name']),
            'points_per_purchase' => $validated['points_per_purchase'] ?? 10,
            'points_to_reward'    => $validated['points_to_reward'] ?? 100,
        ]);

        QrCode::create([
            'business_id' => $business->id,
            'type'        => 'checkin',
            'token'       => QrCode::generateToken(),
            'label'       => 'Main Check-in',
        ]);

        return redirect()->route('dashboard')->with('success', '🎉 Your loyalty program is ready!');
    }

    public function settings(Request $request)
    {
        $business = $request->user()->business;
        return view('business.settings', compact('business'));
    }

    public function update(Request $request)
    {
        $business  = $request->user()->business;
        $validated = $request->validate([
            'name'                => 'required|string|max:100',
            'phone'               => 'nullable|string|max:30',
            'address'             => 'nullable|string|max:200',
            'city'                => 'nullable|string|max:100',
            'points_per_purchase' => 'required|integer|min:1|max:100',
            'points_to_reward'    => 'required|integer|min:10|max:10000',
            'openai_api_key'      => 'nullable|string|max:200',
        ]);

        $business->update($validated);
        return back()->with('success', 'Settings saved!');
    }
}
