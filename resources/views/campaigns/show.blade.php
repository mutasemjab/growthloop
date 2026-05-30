@extends('layouts.app')

@section('title', __('ui.campaign_detail_title'))

@push('styles')
<style>
    .campaign-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 24px;
        align-items: start;
    }

    .campaign-hero {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: var(--radius); padding: 28px; box-shadow: var(--shadow);
        margin-bottom: 20px;
    }
    .campaign-hero-top {
        display: flex; align-items: flex-start; justify-content: space-between;
        gap: 16px; margin-bottom: 20px; flex-wrap: wrap;
    }
    .campaign-title { font-size: 22px; font-weight: 800; letter-spacing: -.4px; }

    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 12px; font-weight: 700; padding: 5px 14px; border-radius: 20px;
    }
    .status-active    { background: #dcfce7; color: #15803d; }
    .status-draft     { background: var(--surface2); color: var(--text2); }
    .status-completed { background: var(--amber-lt); color: #92400e; }

    .message-bubble {
        background: var(--bg); border-radius: var(--radius);
        padding: 20px; font-size: 15px; line-height: 1.7;
        color: var(--text); border-left: 4px solid var(--accent);
        white-space: pre-wrap;
    }
    [dir="rtl"] .message-bubble { border-left: none; border-right: 4px solid var(--accent); }

    .meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 20px; }
    .meta-item {
        background: var(--bg); border-radius: var(--radius-sm); padding: 14px;
    }
    .meta-label { font-size: 11px; font-weight: 700; color: var(--text3); text-transform: uppercase; letter-spacing: .06em; margin-bottom: 4px; }
    .meta-value { font-size: 14px; font-weight: 600; color: var(--text); }

    .reach-card {
        background: linear-gradient(135deg, var(--accent) 0%, #40916c 100%);
        border-radius: var(--radius); padding: 24px; color: white; margin-bottom: 16px;
        text-align: center;
    }
    .reach-icon { font-size: 32px; margin-bottom: 8px; }
    .reach-val { font-size: 42px; font-weight: 900; letter-spacing: -.05em; line-height: 1; }
    .reach-lbl { font-size: 13px; opacity: .8; margin-top: 4px; }

    .action-card {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: var(--radius); padding: 20px; box-shadow: var(--shadow);
    }
    .action-title { font-size: 13px; font-weight: 700; margin-bottom: 14px; }

    .segment-display {
        display: flex; align-items: center; gap: 8px;
        font-size: 14px; font-weight: 600;
        background: var(--bg); padding: 10px 14px; border-radius: var(--radius-sm);
        margin-bottom: 14px;
    }

    @media (max-width: 900px) {
        .campaign-layout { grid-template-columns: 1fr; }
        .meta-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>📣 {{ __('ui.campaign_detail_title') }}</h1>
        <p>{{ $campaign->name }}</p>
    </div>
    <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">{{ __('ui.back') }}</a>
</div>

<div class="campaign-layout">

    {{-- LEFT: Details --}}
    <div>
        <div class="campaign-hero">
            <div class="campaign-hero-top">
                <div>
                    <div class="campaign-title">{{ $campaign->name }}</div>
                    <div style="margin-top:6px;font-size:13px;color:var(--text2)">
                        {{ __('ui.campaign_created', ['date' => $campaign->created_at->format('M j, Y')]) }}
                    </div>
                </div>
                <span class="status-badge status-{{ $campaign->status }}">
                    {{ $campaign->status === 'active' ? '🟢' : ($campaign->status === 'completed' ? '✅' : '⚪') }}
                    @if($campaign->status === 'active') {{ __('ui.active_campaigns') }}
                    @elseif($campaign->status === 'completed') {{ __('ui.completed_campaigns') }}
                    @else {{ __('ui.draft_campaigns') }}
                    @endif
                </span>
            </div>

            {{-- Message --}}
            <div style="font-size:12px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px">
                {{ __('ui.campaign_message_lbl') }}
            </div>
            <div class="message-bubble">{{ $campaign->message ?: __('ui.no_message') }}</div>

            {{-- Meta --}}
            <div class="meta-grid">
                <div class="meta-item">
                    <div class="meta-label">{{ __('ui.type_label_col') }}</div>
                    <div class="meta-value">
                        @php $typeLabels = [
                            'offer'        => __('ui.type_offer_badge'),
                            'reactivation' => __('ui.type_reactivation_badge'),
                            'vip'          => __('ui.type_vip_badge'),
                            'announcement' => __('ui.type_announcement_badge'),
                        ]; @endphp
                        {{ $typeLabels[$campaign->type] ?? ucfirst($campaign->type) }}
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">{{ __('ui.audience_col') }}</div>
                    <div class="meta-value">{{ __('ui.audience_customers', ['segment' => ucfirst($campaign->target_segment)]) }}</div>
                </div>
                @if($campaign->starts_at)
                <div class="meta-item">
                    <div class="meta-label">{{ __('ui.date_start') }}</div>
                    <div class="meta-value">{{ $campaign->starts_at->format('M j, Y') }}</div>
                </div>
                @endif
                @if($campaign->ends_at)
                <div class="meta-item">
                    <div class="meta-label">{{ __('ui.date_end') }}</div>
                    <div class="meta-value">{{ $campaign->ends_at->format('M j, Y') }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- RIGHT: Stats + Actions --}}
    <div>
        <div class="reach-card">
            <div class="reach-icon">👥</div>
            <div class="reach-val">{{ number_format($campaign->reach_count) }}</div>
            <div class="reach-lbl">{{ __('ui.customers_in_audience') }}</div>
        </div>

        <div class="action-card">
            <div class="action-title">{{ __('ui.update_status') }}</div>
            <div class="segment-display">
                @php $segEmoji = ['all'=>'👥','active'=>'🟢','inactive'=>'😴','vip'=>'👑'][$campaign->target_segment] ?? '👥'; @endphp
                {{ $segEmoji }} {{ __('ui.audience_customers', ['segment' => ucfirst($campaign->target_segment)]) }}
            </div>
            <form action="{{ route('campaigns.status', $campaign) }}" method="POST">
                @csrf @method('PATCH')
                <div class="form-group">
                    <select name="status" class="form-control">
                        <option value="draft"     {{ $campaign->status === 'draft' ? 'selected' : '' }}>{{ __('ui.status_draft') }}</option>
                        <option value="active"    {{ $campaign->status === 'active' ? 'selected' : '' }}>{{ __('ui.status_active') }}</option>
                        <option value="completed" {{ $campaign->status === 'completed' ? 'selected' : '' }}>{{ __('ui.status_completed') }}</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-sm" style="width:100%;justify-content:center">
                    {{ __('ui.update_status') }}
                </button>
            </form>

            <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border)">
                <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST"
                    onsubmit="return confirm('{{ __('ui.delete_confirm') }}')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" style="width:100%;justify-content:center">
                        {{ __('ui.delete_campaign') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
