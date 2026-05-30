<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Services\LoyaltyService;
use Illuminate\Http\Request;

class CheckinController extends Controller
{
    public function __construct(private LoyaltyService $loyaltyService) {}

    public function scan(string $token)
    {
        $qr       = QrCode::where('token', $token)->where('is_active', true)->firstOrFail();
        $business = $qr->business;

        return view('checkin.form', compact('qr', 'business'));
    }

    public function submit(Request $request, string $token)
    {
        $qr       = QrCode::where('token', $token)->where('is_active', true)->firstOrFail();
        $business = $qr->business;

        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:150',
        ]);

        $qr->increment('scan_count');

        $result = $this->loyaltyService->processCheckin($business, $validated);

        return view('checkin.success', [
            'business' => $business,
            'customer' => $result['customer'],
            'points'   => $result['points'],
            'is_new'   => $result['is_new'],
        ]);
    }
}
