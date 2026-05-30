@extends('layouts.app')

@section('title', __('ui.campaigns_title'))

@push('styles')
<style>
    .campaigns-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 24px; }

    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 20px;
    }
    .status-active    { background: #dcfce7; color: #15803d; }
    .status-draft     { background: var(--surface2); color: var(--text2); }
    .status-completed { background: var(--amber-lt); color: #92400e; }

    .segment-badge {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 20px;
    }
    .seg-all      { background: #ede9fe; color: #6d28d9; }
    .seg-active   { background: #dcfce7; color: #15803d; }
    .seg-inactive { background: var(--rose-lt); color: var(--rose); }
    .seg-vip      { background: var(--amber-lt); color: #92400e; }

    .campaign-row { transition: background .1s; }
    .campaign-name { font-size: 14px; font-weight: 600; }
    .campaign-msg  { font-size: 12px; color: var(--text2); margin-top: 2px; max-width: 280px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    .reach-pill {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 12px; font-weight: 600; color: var(--accent);
    }

    .empty-campaigns {
        text-align: center; padding: 64px 24px;
        background: var(--surface); border: 1px solid var(--border);
        border-radius: var(--radius); box-shadow: var(--shadow);
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>{{ __('ui.campaigns_title') }}</h1>
        <p>{{ __('ui.campaigns_subtitle') }}</p>
    </div>
    <a href="{{ route('campaigns.create') }}" class="btn btn-primary">
        {{ __('ui.new_campaign') }}
    </a>
</div>

{{-- Stats --}}
<div class="campaigns-stats">
    <div class="stat-card">
        <div class="stat-icon">📣</div>
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-label">{{ __('ui.total_campaigns') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🟢</div>
        <div class="stat-value">{{ $stats['active'] }}</div>
        <div class="stat-label">{{ __('ui.active_campaigns') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📝</div>
        <div class="stat-value">{{ $stats['draft'] }}</div>
        <div class="stat-label">{{ __('ui.draft_campaigns') }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $stats['completed'] }}</div>
        <div class="stat-label">{{ __('ui.completed_campaigns') }}</div>
    </div>
</div>

@if($campaigns->isEmpty())
<div class="empty-campaigns">
    <div style="font-size:56px;margin-bottom:16px">📣</div>
    <div style="font-size:18px;font-weight:700;margin-bottom:8px">{{ __('ui.no_campaigns') }}</div>
    <div style="font-size:14px;color:var(--text2);margin-bottom:24px">
        {{ __('ui.no_campaigns_hint') }}
    </div>
    <a href="{{ route('campaigns.create') }}" class="btn btn-primary" style="padding:12px 28px">
        {{ __('ui.create_first_campaign') }}
    </a>
</div>
@else
<div class="card" style="padding:0">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>{{ __('ui.col_campaign') }}</th>
                    <th>{{ __('ui.col_type') }}</th>
                    <th>{{ __('ui.col_audience') }}</th>
                    <th>{{ __('ui.col_reach') }}</th>
                    <th>{{ __('ui.col_status') }}</th>
                    <th>{{ __('ui.col_created') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($campaigns as $campaign)
                <tr class="campaign-row">
                    <td>
                        <div class="campaign-name">{{ $campaign->name }}</div>
                        @if($campaign->message)
                        <div class="campaign-msg">{{ $campaign->message }}</div>
                        @endif
                    </td>
                    <td>
                        @php
                        $typeLabels = [
                            'offer'        => __('ui.type_offer_badge'),
                            'reactivation' => __('ui.type_reactivation_badge'),
                            'vip'          => __('ui.type_vip_badge'),
                            'announcement' => __('ui.type_announcement_badge'),
                        ];
                        @endphp
                        <span class="text-sm">{{ $typeLabels[$campaign->type] ?? $campaign->type }}</span>
                    </td>
                    <td>
                        @php $segClass = ['all'=>'seg-all','active'=>'seg-active','inactive'=>'seg-inactive','vip'=>'seg-vip'][$campaign->target_segment] ?? 'seg-all'; @endphp
                        <span class="segment-badge {{ $segClass }}">
                            {{ __('ui.audience_customers', ['segment' => ucfirst($campaign->target_segment)]) }}
                        </span>
                    </td>
                    <td>
                        <span class="reach-pill">
                            👥 {{ number_format($campaign->reach_count) }}
                        </span>
                    </td>
                    <td>
                        <span class="status-badge status-{{ $campaign->status }}">
                            {{ $campaign->status === 'active' ? '🟢' : ($campaign->status === 'completed' ? '✅' : '⚪') }}
                            @if($campaign->status === 'active') {{ __('ui.active_campaigns') }}
                            @elseif($campaign->status === 'completed') {{ __('ui.completed_campaigns') }}
                            @else {{ __('ui.draft_campaigns') }}
                            @endif
                        </span>
                    </td>
                    <td class="text-sm text-muted">{{ $campaign->created_at->format('M j, Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('campaigns.show', $campaign) }}" class="btn btn-secondary btn-xs">{{ __('ui.view') }}</a>
                            <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST"
                                onsubmit="return confirm('{{ __('ui.delete') }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs">{{ __('ui.delete') }}</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
