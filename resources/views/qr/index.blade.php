@extends('layouts.app')
@section('title', __('ui.qr_title'))

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>{{ __('ui.qr_title') }}</h1>
        <p>{{ __('ui.qr_subtitle') }}</p>
    </div>
</div>

<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap:20px;">
    @foreach($qrCodes as $qr)
    <div class="card" style="text-align:center;">
        <div style="display:inline-block; padding:16px; background:white; border-radius:16px; border:3px solid var(--border); margin-bottom:16px; box-shadow:var(--shadow);">
            <img src="{{ $qr->qr_image_url }}" alt="QR Code" style="width:180px; height:180px; display:block;">
        </div>

        <h3 style="font-size:16px; font-weight:600; margin-bottom:4px;">{{ $qr->label ?? __('ui.checkin_qr') }}</h3>
        <p class="text-sm text-muted" style="margin-bottom:12px;">
            {!! __('ui.qr_scanned', ['count' => '<strong>' . number_format($qr->scan_count) . '</strong>']) !!}
        </p>

        <div style="background:var(--bg); border-radius:10px; padding:10px; margin-bottom:16px; font-family:var(--mono); font-size:12px; color:var(--text2); word-break:break-all;">
            {{ $qr->checkin_url }}
        </div>

        <div style="display:flex; gap:8px; justify-content:center;">
            <a href="{{ $qr->checkin_url }}" target="_blank" class="btn btn-secondary btn-sm">{{ __('ui.qr_open') }}</a>
            <a href="{{ $qr->qr_image_url }}" download="growthloop-qr.png" class="btn btn-primary btn-sm">{{ __('ui.qr_download') }}</a>
        </div>
    </div>
    @endforeach

    {{-- How to use card --}}
    <div class="card" style="border: 2px dashed var(--border2); background: var(--bg);">
        <div style="text-align:center; padding:20px;">
            <div style="font-size:40px; margin-bottom:16px;">📱</div>
            <h3 style="font-size:16px; font-weight:600; margin-bottom:8px;">{{ __('ui.qr_how_title') }}</h3>
            <div style="text-align:left; margin-top:16px;">
                @foreach([__('ui.qr_step_1'), __('ui.qr_step_2'), __('ui.qr_step_3'), __('ui.qr_step_4')] as $i => $step)
                <div style="display:flex; gap:12px; align-items:flex-start; margin-bottom:12px;">
                    <span style="width:24px; height:24px; background:var(--accent); color:white; border-radius:50%; display:grid; place-items:center; font-size:11px; font-weight:700; flex-shrink:0;">{{ $i + 1 }}</span>
                    <span class="text-sm" style="padding-top:3px;">{{ $step }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection
