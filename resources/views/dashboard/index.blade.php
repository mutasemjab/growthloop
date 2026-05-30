@extends('layouts.app')
@section('title', __('ui.nav_dashboard'))

@section('content')

{{-- Welcome Bar --}}
<div class="page-header">
    <div class="page-header-left">
        <h1>{{ now()->hour < 12 ? __('ui.greeting_morning') : (now()->hour < 17 ? __('ui.greeting_afternoon') : __('ui.greeting_evening')) }} 👋</h1>
        <p>{!! __('ui.dashboard_subtitle', ['business' => '<strong>' . e($business->name) . '</strong>']) !!}</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('customers.create') }}" class="btn btn-secondary btn-sm">{{ __('ui.new_customer') }}</a>
        <a href="{{ route('qr.index') }}" class="btn btn-primary btn-sm">📱 {{ __('ui.nav_qr_codes') }}</a>
    </div>
</div>

{{-- Stats Grid --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-value">{{ number_format($analytics['totalCustomers']) }}</div>
        <div class="stat-label">{{ __('ui.stat_total_customers') }}</div>
        @if($analytics['newThisWeek'] > 0)
        <div class="stat-delta">{{ __('ui.stat_this_week', ['count' => $analytics['newThisWeek']]) }}</div>
        @endif
    </div>

    <div class="stat-card">
        <div class="stat-icon">🟢</div>
        <div class="stat-value">{{ number_format($analytics['activeCustomers']) }}</div>
        <div class="stat-label">{{ __('ui.stat_active_customers') }}</div>
        <div class="stat-delta" style="color: var(--text3);">{{ __('ui.last_30_days') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">⭐</div>
        <div class="stat-value">{{ number_format($analytics['totalPoints']) }}</div>
        <div class="stat-label">{{ __('ui.stat_points_issued') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">🎁</div>
        <div class="stat-value">{{ number_format($analytics['redeemCount']) }}</div>
        <div class="stat-label">{{ __('ui.stat_rewards_redeemed') }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">💎</div>
        <div class="stat-value">{{ number_format($analytics['vipCustomers']) }}</div>
        <div class="stat-label">{{ __('ui.stat_vip_customers') }}</div>
    </div>

    <div class="stat-card" style="background: var(--surface2);">
        <div class="stat-icon">😴</div>
        <div class="stat-value" style="color: var(--text2);">{{ number_format($analytics['inactiveCustomers']) }}</div>
        <div class="stat-label">{{ __('ui.stat_inactive') }}</div>
        @if($analytics['inactiveCustomers'] > 0)
        <div class="stat-delta" style="color:var(--rose);">
            <a href="{{ route('customers.index', ['segment' => 'inactive']) }}" style="color:inherit; text-decoration:none;">{{ __('ui.view_all') }}</a>
        </div>
        @endif
    </div>
</div>

{{-- Main Grid --}}
<div style="display: grid; grid-template-columns: 1fr 360px; gap: 20px;">
    {{-- Recent Activity --}}
    <div>
        <div class="card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;">
                <div class="card-title">{{ __('ui.recent_activity') }}</div>
                <a href="{{ route('customers.index') }}" class="btn btn-ghost btn-xs">{{ __('ui.view_all') }}</a>
            </div>
            @if($analytics['recentActivity']->isNotEmpty())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('ui.col_customer') }}</th>
                            <th>{{ __('ui.col_action') }}</th>
                            <th>{{ __('ui.col_points') }}</th>
                            <th>{{ __('ui.col_when') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($analytics['recentActivity'] as $tx)
                        <tr>
                            <td>
                                <div style="font-weight:500;">{{ $tx->customer->name }}</div>
                                <div class="text-xs text-muted">{{ $tx->customer->phone }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $tx->is_positive ? 'badge-emerald' : 'badge-rose' }}">
                                    {{ $tx->type_label }}
                                </span>
                            </td>
                            <td style="font-family: var(--mono); font-weight: 600;">
                                <span style="color: {{ $tx->is_positive ? 'var(--accent)' : 'var(--red)' }}">
                                    {{ $tx->is_positive ? '+' : '' }}{{ number_format($tx->points) }}
                                </span>
                            </td>
                            <td class="text-muted text-sm">{{ $tx->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div style="text-align:center; padding: 40px 20px;">
                <div style="font-size:36px; margin-bottom:12px;">📭</div>
                <p class="text-muted">{{ __('ui.no_activity') }}</p>
                <a href="{{ route('qr.index') }}" class="btn btn-primary btn-sm mt-16" style="margin-top:16px;">{{ __('ui.get_qr_code') }}</a>
            </div>
            @endif
        </div>

        {{-- Quick Add Points --}}
        <div class="card mt-16" style="margin-top:16px;">
            <div class="card-title mb-16" style="margin-bottom:14px;">⚡ {{ __('ui.quick_add_points') }}</div>
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf
                <div style="display:grid; grid-template-columns: 1fr 1fr auto; gap: 10px; align-items:end;">
                    <div>
                        <label class="form-label">{{ __('ui.customer_phone') }}</label>
                        <input type="text" name="phone" class="form-control" placeholder="+962 79..." required>
                    </div>
                    <div>
                        <label class="form-label">{{ __('ui.name_if_new') }}</label>
                        <input type="text" name="name" class="form-control" placeholder="{{ __('ui.your_name') }}">
                    </div>
                    <button type="submit" class="btn btn-primary">+</button>
                </div>
                <p class="form-hint mt-4">{{ __('ui.phone_auto_match') }}</p>
            </form>
        </div>
    </div>

    {{-- Smart Suggestions sidebar --}}
    <div>
        <div class="card" style="border: 1.5px solid var(--accent-lt);">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
                <div style="font-size:14px; font-weight:600;">✨ {{ __('ui.smart_suggestions') }}</div>
                <a href="{{ route('suggestions.index') }}" class="btn btn-ghost btn-xs">{{ __('ui.see_all') }}</a>
            </div>
            <p class="text-xs text-muted" style="margin-bottom:16px;">{{ __('ui.ideas_to_grow') }}</p>

            @forelse($suggestions->take(4) as $s)
            <div style="padding: 12px; background: var(--bg); border-radius: var(--radius-sm); margin-bottom: 10px; border: 1px solid var(--border);">
                <div style="display:flex; gap:10px; align-items:flex-start;">
                    <span style="font-size:20px; line-height:1.4;">{{ is_object($s) ? ($s->icon ?? '💡') : ($s['icon'] ?? '💡') }}</span>
                    <div>
                        <div style="font-size:13px; font-weight:600; margin-bottom:3px;">{{ is_object($s) ? $s->title : $s['title'] }}</div>
                        <div class="text-xs text-muted">{{ Str::limit(is_object($s) ? $s->body : $s['body'], 80) }}</div>
                    </div>
                </div>
            </div>
            @empty
            <div style="text-align:center; padding:20px;">
                <p class="text-sm text-muted">{{ __('ui.ideas_to_grow') }}</p>
            </div>
            @endforelse
        </div>

        {{-- QR Quick Access --}}
        @if($business->mainQrCode)
        <div class="card mt-16" style="margin-top:16px; text-align:center;">
            <div class="card-title mb-16" style="margin-bottom:10px;">📱 {{ __('ui.your_checkin_qr') }}</div>
            <img src="{{ $business->mainQrCode->qr_image_url }}" alt="QR Code" style="width:120px; height:120px; border-radius:12px; border:3px solid var(--border);">
            <p class="text-xs text-muted mt-8" style="margin-top:8px;">{{ __('ui.qr_scan_hint') }}</p>
            <a href="{{ route('qr.index') }}" class="btn btn-secondary btn-sm" style="margin-top:12px;">{{ __('ui.manage_qr') }}</a>
        </div>
        @endif

        {{-- Segments Quick View --}}
        <div class="card mt-16" style="margin-top:16px;">
            <div class="card-title" style="margin-bottom:12px;">{{ __('ui.customer_segments') }}</div>
            <div style="display:flex; flex-direction:column; gap:8px;">
                <div style="display:flex; align-items:center; justify-content:space-between; padding:8px 12px; background:var(--accent-lt); border-radius:8px;">
                    <span style="font-size:13px; font-weight:500; color:var(--accent);">🟢 {{ __('ui.filter_active') }}</span>
                    <span style="font-weight:600; color:var(--accent);">{{ $analytics['activeCustomers'] }}</span>
                </div>
                <div style="display:flex; align-items:center; justify-content:space-between; padding:8px 12px; background:var(--amber-lt); border-radius:8px;">
                    <span style="font-size:13px; font-weight:500; color:#92400e;">💎 {{ __('ui.filter_vip') }}</span>
                    <span style="font-weight:600; color:#92400e;">{{ $analytics['vipCustomers'] }}</span>
                </div>
                <div style="display:flex; align-items:center; justify-content:space-between; padding:8px 12px; background:var(--surface2); border-radius:8px;">
                    <span style="font-size:13px; font-weight:500; color:var(--text2);">😴 {{ __('ui.filter_inactive') }}</span>
                    <span style="font-weight:600; color:var(--text2);">{{ $analytics['inactiveCustomers'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
