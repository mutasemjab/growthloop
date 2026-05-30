<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QrCodeController extends Controller
{
    public function index(Request $request)
    {
        $business = $request->user()->business;
        $qrCodes  = $business->qrCodes()->latest()->get();
        return view('qr.index', compact('business', 'qrCodes'));
    }
}
