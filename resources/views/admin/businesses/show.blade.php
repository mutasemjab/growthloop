@extends('layouts.admin')
@section('title', $business->name)
@section('breadcrumb', __('ui.admin_businesses') . ' / ' . $business->name)

@section('content')

{{-- Business info + controls --}}
<div style="display:flex;gap:16px;margin-bottom:24px;flex-wrap:wrap;">
    <div class="card" style="flex:1;min-width:280px;margin-bottom:0;">
        <div class="card-body">
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px;">
                <div style="width:52px;height:52px;border-radius:12px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:26px;">
                    {{ $business->getCategoryEmoji() }}
                </div>
                <div>
                    <div style="font-size:18px;font-weight:700;">{{ $business->name }}</div>
                    <div style="color:var(--text-muted);font-size:13px;">{{ ucfirst($business->category) }} · {{ $business->city }}</div>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:13px;">
                <div><span style="color:var(--text-muted);">{{ __('ui.owner_label') }}</span> {{ $business->user?->name }}</div>
                <div><span style="color:var(--text-muted);">{{ __('ui.email_label') }}</span> {{ $business->user?->email }}</div>
                <div><span style="color:var(--text-muted);">{{ __('ui.phone_label') }}</span> {{ $business->phone ?: '—' }}</div>
                <div><span style="color:var(--text-muted);">{{ __('ui.points_visit_label') }}</span> {{ $business->points_per_purchase }}</div>
                <div><span style="color:var(--text-muted);">{{ __('ui.points_reward_label') }}</span> {{ $business->points_to_reward }}</div>
                <div><span style="color:var(--text-muted);">{{ __('ui.ai_key_label') }}</span> {{ $business->openai_api_key ? __('ui.ai_key_set') : __('ui.ai_key_none') }}</div>
            </div>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px;min-width:200px;">
        <form method="POST" action="{{ route('admin.businesses.update', $business) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="is_active" value="{{ $business->is_active ? 0 : 1 }}">
            <button type="submit" class="btn {{ $business->is_active ? 'btn-danger' : 'btn-primary' }}" style="width:100%;">
                {{ $business->is_active ? __('ui.deactivate_business') : __('ui.activate_business') }}
            </button>
        </form>
        <a href="{{ route('admin.businesses.index') }}" class="btn btn-outline" style="justify-content:center;">{{ __('ui.back_to_list') }}</a>
    </div>
</div>

{{-- Stats row --}}
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);">
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-val">{{ number_format($stats['total_customers']) }}</div>
        <div class="stat-lbl">{{ __('ui.col_customers_h') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🔄</div>
        <div class="stat-val">{{ number_format($stats['total_transactions']) }}</div>
        <div class="stat-lbl">{{ __('ui.stat_transactions') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⭐</div>
        <div class="stat-val">{{ number_format($stats['total_points_issued']) }}</div>
        <div class="stat-lbl">{{ __('ui.stat_points_all') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🎁</div>
        <div class="stat-val">{{ number_format($stats['rewards_redeemed']) }}</div>
        <div class="stat-lbl">{{ __('ui.rewards_redeemed_lbl') }}</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;flex-wrap:wrap;">
    {{-- Customers list --}}
    <div class="card" style="margin-bottom:0;">
        <div class="card-header">
            <h3>{{ __('ui.customers_recent_10') }}</h3>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>{{ __('ui.col_name') }}</th>
                        <th>{{ __('ui.col_segment') }}</th>
                        <th>{{ __('ui.col_points') }}</th>
                        <th>{{ __('ui.col_visits') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $c)
                    <tr>
                        <td>
                            <div style="font-weight:500;">{{ $c->name }}</div>
                            <div style="font-size:11px;color:var(--text-muted);">{{ $c->phone }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $c->segment === 'vip' ? 'badge-yellow' : ($c->segment === 'active' ? 'badge-green' : 'badge-gray') }}">
                                {{ ucfirst($c->segment) }}
                            </span>
                        </td>
                        <td>{{ number_format($c->total_points) }}</td>
                        <td>{{ $c->total_visits }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:24px;color:var(--text-muted);">{{ __('ui.no_customers_yet') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent transactions --}}
    <div class="card" style="margin-bottom:0;">
        <div class="card-header">
            <h3>{{ __('ui.recent_transactions') }}</h3>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>{{ __('ui.col_customer') }}</th>
                        <th>{{ __('ui.col_type') }}</th>
                        <th>{{ __('ui.col_points') }}</th>
                        <th>{{ __('ui.col_date') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransactions as $tx)
                    <tr>
                        <td>{{ $tx->customer?->name ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $tx->type === 'earn' ? 'badge-green' : ($tx->type === 'redeem' ? 'badge-violet' : 'badge-gray') }}">
                                {{ $tx->type_label ?? ucfirst($tx->type) }}
                            </span>
                        </td>
                        <td style="{{ $tx->points > 0 ? 'color:#065f46;font-weight:600;' : 'color:#991b1b;font-weight:600;' }}">
                            {{ $tx->points > 0 ? '+' : '' }}{{ $tx->points }}
                        </td>
                        <td style="color:var(--text-muted);font-size:12px;">{{ $tx->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:24px;color:var(--text-muted);">{{ __('ui.no_transactions_yet') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
