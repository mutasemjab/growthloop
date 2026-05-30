@extends('layouts.admin')
@section('title', __('ui.admin_overview'))
@section('breadcrumb', __('ui.platform_dashboard'))

@section('content')

{{-- Stats grid --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🏢</div>
        <div class="stat-val">{{ number_format($stats['total_businesses']) }}</div>
        <div class="stat-lbl">{{ __('ui.stat_total_businesses') }}</div>
        <div class="stat-sub">{{ __('ui.stat_this_week', ['count' => $stats['new_businesses_week']]) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-val">{{ number_format($stats['total_customers']) }}</div>
        <div class="stat-lbl">{{ __('ui.col_customers_h') }}</div>
        <div class="stat-sub">{{ __('ui.stat_all_businesses') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🔄</div>
        <div class="stat-val">{{ number_format($stats['total_transactions']) }}</div>
        <div class="stat-lbl">{{ __('ui.stat_transactions') }}</div>
        <div class="stat-sub">{{ __('ui.stat_lifetime') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⭐</div>
        <div class="stat-val">{{ number_format($stats['total_points_issued']) }}</div>
        <div class="stat-lbl">{{ __('ui.stat_points_all') }}</div>
        <div class="stat-sub">{{ __('ui.stat_earned_platform') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📅</div>
        <div class="stat-val">{{ $stats['new_businesses_month'] }}</div>
        <div class="stat-lbl">{{ __('ui.stat_new_this_month') }}</div>
        <div class="stat-sub">{{ __('ui.stat_businesses_signed') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📈</div>
        <div class="stat-val">{{ $stats['new_businesses_week'] }}</div>
        <div class="stat-lbl">{{ __('ui.stat_new_this_week') }}</div>
        <div class="stat-sub">{{ __('ui.stat_recent_growth') }}</div>
    </div>
</div>

{{-- Recent signups table --}}
<div class="card">
    <div class="card-header">
        <h3>{{ __('ui.recent_signups') }}</h3>
        <a href="{{ route('admin.businesses.index') }}" class="btn btn-outline btn-sm">{{ __('ui.view_all_link') }}</a>
    </div>
    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>{{ __('ui.col_business') }}</th>
                    <th>{{ __('ui.col_owner') }}</th>
                    <th>{{ __('ui.col_category') }}</th>
                    <th>{{ __('ui.col_city') }}</th>
                    <th>{{ __('ui.col_customers_h') }}</th>
                    <th>{{ __('ui.col_status_h') }}</th>
                    <th>{{ __('ui.col_joined') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBusinesses as $biz)
                <tr>
                    <td>
                        <a href="{{ route('admin.businesses.show', $biz) }}" style="font-weight:600;color:#0f172a;text-decoration:none;">
                            {{ $biz->name }}
                        </a>
                    </td>
                    <td style="color:var(--text-muted);">{{ $biz->user?->email ?? '—' }}</td>
                    <td>
                        <span class="badge badge-blue">{{ ucfirst($biz->category) }}</span>
                    </td>
                    <td style="color:var(--text-muted);">{{ $biz->city ?: '—' }}</td>
                    <td>{{ $biz->customers_count }}</td>
                    <td>
                        @if($biz->is_active)
                            <span class="badge badge-green">{{ __('ui.status_active_badge') }}</span>
                        @else
                            <span class="badge badge-red">{{ __('ui.status_inactive_badge') }}</span>
                        @endif
                    </td>
                    <td style="color:var(--text-muted);">{{ $biz->created_at->format('M j, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:32px;color:var(--text-muted);">
                        {{ __('ui.no_businesses') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
