@extends('layouts.app')
@section('title', __('ui.settings_title'))

@section('content')

<div style="max-width: 600px;">
    <div class="page-header">
        <div class="page-header-left">
            <h1>{{ __('ui.settings_title') }}</h1>
            <p>{{ __('ui.settings_subtitle') }}</p>
        </div>
    </div>

    <div class="card mb-16" style="margin-bottom:16px;">
        <h3 style="font-size:15px; font-weight:600; margin-bottom:18px;">{{ __('ui.business_details') }}</h3>
        <form action="{{ route('business.update') }}" method="POST">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label">{{ __('ui.business_name') }}</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $business->name) }}" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">{{ __('ui.phone') }}</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $business->phone) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('ui.city') }}</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city', $business->city) }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('ui.address') }}</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $business->address) }}">
            </div>

            <hr style="border: none; border-top: 1px solid var(--border); margin: 20px 0;">

            <h3 style="font-size:15px; font-weight:600; margin-bottom:16px;">{{ __('ui.loyalty_rules') }}</h3>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">{{ __('ui.points_per_visit_label') }}</label>
                    <input type="number" name="points_per_purchase" class="form-control" value="{{ old('points_per_purchase', $business->points_per_purchase) }}" min="1" max="100" required>
                    <p class="form-hint">{{ __('ui.points_per_visit_hint') }}</p>
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('ui.points_first_reward') }}</label>
                    <input type="number" name="points_to_reward" class="form-control" value="{{ old('points_to_reward', $business->points_to_reward) }}" min="10" required>
                    <p class="form-hint">{{ __('ui.points_first_reward_hint') }}</p>
                </div>
            </div>

            <hr style="border: none; border-top: 1px solid var(--border); margin: 20px 0;">

            <h3 style="font-size:15px; font-weight:600; margin-bottom:4px;">{{ __('ui.ai_settings') }}</h3>
            <p class="text-sm text-muted" style="margin-bottom:14px;">
                {{ __('ui.ai_settings_hint') }}
                <a href="https://platform.openai.com/api-keys" target="_blank" style="color:var(--accent);">{{ __('ui.get_key') }}</a>
            </p>
            <div class="form-group">
                <label class="form-label">{{ __('ui.openai_key') }}</label>
                <input type="password" name="openai_api_key" class="form-control"
                    value="{{ $business->openai_api_key ? str_repeat('•', 20) : '' }}"
                    placeholder="sk-...">
                <p class="form-hint">{{ __('ui.openai_key_hint') }}</p>
            </div>

            @if($business->ai_last_run_at)
            <p class="text-xs text-muted" style="margin-bottom:12px;">
                {{ __('ui.ai_last_run', ['time' => $business->ai_last_run_at->diffForHumans()]) }}
            </p>
            @endif

            <button type="submit" class="btn btn-primary">{{ __('ui.save_settings') }}</button>
        </form>
    </div>

    <div class="card" style="background:var(--surface2); border-color:var(--border2);">
        <h3 style="font-size:14px; font-weight:600; margin-bottom:6px;">{{ __('ui.account') }}</h3>
        <p class="text-sm text-muted">{{ auth()->user()->email }}</p>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="btn btn-danger btn-sm" style="margin-top:12px;">{{ __('ui.sign_out') }}</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
    </div>
</div>

@endsection
