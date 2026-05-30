@extends('layouts.app')

@section('title', __('ui.growth_title'))

@push('styles')
<style>
    /* ── Growth Plan specific styles ─────────────────────────────────── */
    .plan-hero {
        background: linear-gradient(135deg, var(--accent) 0%, #40916c 100%);
        border-radius: var(--radius);
        padding: 28px 32px;
        color: white;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        position: relative;
        overflow: hidden;
    }
    .plan-hero::before {
        content: '';
        position: absolute;
        right: -30px; top: -40px;
        width: 200px; height: 200px;
        background: rgba(255,255,255,.06);
        border-radius: 50%;
    }
    .plan-hero-left {}
    .plan-hero-week {
        font-size: 12px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        opacity: .75; margin-bottom: 6px;
    }
    .plan-hero-title { font-size: 22px; font-weight: 800; letter-spacing: -.4px; margin-bottom: 8px; }
    .plan-hero-summary { font-size: 15px; opacity: .85; line-height: 1.5; max-width: 540px; }
    .plan-hero-actions { display: flex; gap: 10px; flex-wrap: wrap; }

    .btn-white {
        background: white; color: var(--accent);
        border: none; font-weight: 700;
    }
    .btn-white:hover { background: var(--accent-lt); }
    .btn-white-outline {
        background: transparent; color: white;
        border: 1.5px solid rgba(255,255,255,.4);
    }
    .btn-white-outline:hover { background: rgba(255,255,255,.1); }

    /* ── Strategy card ───────────────────────────────────────────────── */
    .strategy-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: var(--shadow);
    }
    .strategy-header {
        display: flex; align-items: center; gap: 14px; margin-bottom: 16px;
    }
    .strategy-icon {
        width: 48px; height: 48px;
        background: var(--accent-lt);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px; flex-shrink: 0;
    }
    .strategy-title { font-size: 17px; font-weight: 700; letter-spacing: -.3px; }
    .strategy-body { font-size: 14px; color: var(--text2); line-height: 1.65; margin-bottom: 16px; }
    .strategy-steps { list-style: none; display: flex; flex-direction: column; gap: 8px; }
    .strategy-step {
        display: flex; align-items: flex-start; gap: 10px;
        font-size: 14px; color: var(--text);
    }
    .step-num {
        width: 22px; height: 22px; background: var(--accent); color: white;
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700; flex-shrink: 0; margin-top: 2px;
    }

    /* ── Section label ───────────────────────────────────────────────── */
    .plan-section-title {
        font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase;
        color: var(--text3); margin-bottom: 14px; margin-top: 8px;
        display: flex; align-items: center; gap: 8px;
    }
    .plan-section-title::after {
        content: ''; flex: 1; height: 1px; background: var(--border);
    }

    /* ── Idea / offer cards ──────────────────────────────────────────── */
    .plan-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; margin-bottom: 28px; }
    .plan-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px;
        box-shadow: var(--shadow);
        display: flex; gap: 14px;
        transition: transform .15s, box-shadow .15s;
    }
    .plan-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }
    .plan-card-icon {
        font-size: 28px; line-height: 1; flex-shrink: 0;
        width: 44px; height: 44px;
        background: var(--accent-lt); border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
    }
    .plan-card-title { font-size: 14px; font-weight: 700; margin-bottom: 5px; }
    .plan-card-body { font-size: 13px; color: var(--text2); line-height: 1.55; }
    .plan-card-meta { margin-top: 10px; }

    .impact-badge {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 20px;
    }
    .impact-high   { background: #dcfce7; color: #15803d; }
    .impact-medium { background: var(--amber-lt); color: #92400e; }
    .impact-low    { background: var(--surface2); color: var(--text2); }

    .discount-chip {
        display: inline-flex; align-items: center; gap: 4px;
        background: var(--violet-lt); color: var(--violet);
        font-size: 11px; font-weight: 700; padding: 2px 10px; border-radius: 20px;
    }

    /* ── Reactivation message card ───────────────────────────────────── */
    .reactivation-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px;
        margin-bottom: 14px;
        box-shadow: var(--shadow);
        display: flex; gap: 16px;
    }
    .reactivation-icon {
        font-size: 28px; flex-shrink: 0;
        width: 48px; height: 48px;
        background: var(--rose-lt); border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
    }
    .reactivation-message-text {
        font-size: 13px; color: var(--text2); line-height: 1.65;
        background: var(--bg); border-radius: var(--radius-sm);
        padding: 12px; margin-top: 8px;
        border-left: 3px solid var(--accent);
        font-style: italic;
    }
    [dir="rtl"] .reactivation-message-text { border-left: none; border-right: 3px solid var(--accent); }
    .copy-btn {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 12px; font-weight: 500; padding: 4px 10px;
        background: var(--bg); border: 1px solid var(--border2);
        border-radius: 8px; cursor: pointer; color: var(--text2);
        transition: all .15s; font-family: var(--font);
        margin-top: 8px;
    }
    .copy-btn:hover { background: var(--accent-lt); color: var(--accent); border-color: var(--accent); }
    .copy-btn.copied { background: var(--accent-lt); color: var(--accent); border-color: var(--accent); }

    /* ── Empty state ─────────────────────────────────────────────────── */
    .empty-state {
        text-align: center; padding: 64px 24px;
        background: var(--surface); border: 1px solid var(--border);
        border-radius: var(--radius); box-shadow: var(--shadow);
    }
    .empty-icon { font-size: 56px; margin-bottom: 16px; }
    .empty-title { font-size: 18px; font-weight: 700; margin-bottom: 8px; }
    .empty-sub { font-size: 14px; color: var(--text2); margin-bottom: 24px; }

    @media (max-width: 768px) {
        .plan-hero { padding: 20px; }
        .plan-cards { grid-template-columns: 1fr; }
        .plan-hero-title { font-size: 18px; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>{{ __('ui.growth_title') }}</h1>
        <p>{{ __('ui.growth_subtitle') }}</p>
    </div>
    <form action="{{ route('growth.generate') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">
            {{ __('ui.generate_new_plan') }}
        </button>
    </form>
</div>

@if($plan)

{{-- Hero banner --}}
<div class="plan-hero">
    <div class="plan-hero-left">
        <div class="plan-hero-week">{{ __('ui.week_label', ['week' => now()->format('W'), 'year' => now()->format('Y')]) }}</div>
        <div class="plan-hero-title">{{ __('ui.this_week_plan') }}</div>
        <div class="plan-hero-summary">{{ $plan->week_summary }}</div>
    </div>
    <div class="plan-hero-actions">
        <form action="{{ route('growth.generate') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-white btn-sm">{{ __('ui.refresh_plan') }}</button>
        </form>
    </div>
</div>

{{-- Weekly Strategy --}}
@if($strategy = $plan->weekly_strategy)
<div class="strategy-card">
    <div class="strategy-header">
        <div class="strategy-icon">{{ $strategy['icon'] ?? '🎯' }}</div>
        <div>
            <div class="strategy-title">{{ $strategy['title'] ?? __('ui.this_week_plan') }}</div>
            <div style="font-size:12px;color:var(--text3);margin-top:2px">{{ __('ui.top_priority') }}</div>
        </div>
    </div>
    <div class="strategy-body">{{ $strategy['body'] ?? '' }}</div>
    @if(!empty($strategy['steps']))
    <ul class="strategy-steps">
        @foreach($strategy['steps'] as $i => $step)
        <li class="strategy-step">
            <span class="step-num">{{ $i + 1 }}</span>
            <span>{{ $step }}</span>
        </li>
        @endforeach
    </ul>
    @endif
</div>
@endif

{{-- Marketing Ideas --}}
@if($ideas = $plan->marketing_ideas)
<div class="plan-section-title">{{ __('ui.marketing_ideas') }}</div>
<div class="plan-cards">
    @foreach($ideas as $idea)
    <div class="plan-card">
        <div class="plan-card-icon">{{ $idea['icon'] ?? '💡' }}</div>
        <div>
            <div class="plan-card-title">{{ $idea['title'] }}</div>
            <div class="plan-card-body">{{ $idea['body'] }}</div>
            <div class="plan-card-meta">
                @php $impact = strtolower($idea['impact'] ?? 'medium'); @endphp
                <span class="impact-badge impact-{{ $impact }}">
                    {{ $impact === 'high' ? __('ui.high_impact') : ($impact === 'low' ? __('ui.low_impact') : __('ui.medium_impact')) }}
                </span>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- Promotional Offers --}}
@if($offers = $plan->promotional_offers)
<div class="plan-section-title">{{ __('ui.promotional_offers') }}</div>
<div class="plan-cards">
    @foreach($offers as $offer)
    <div class="plan-card">
        <div class="plan-card-icon" style="background:var(--violet-lt)">{{ $offer['icon'] ?? '🎁' }}</div>
        <div>
            <div class="plan-card-title">{{ $offer['title'] }}</div>
            <div class="plan-card-body">{{ $offer['body'] }}</div>
            @if(!empty($offer['discount']))
            <div class="plan-card-meta">
                <span class="discount-chip">🏷️ {{ $offer['discount'] }}</span>
            </div>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- Reactivation Messages --}}
@if($messages = $plan->reactivation_messages)
<div class="plan-section-title">{{ __('ui.winback_messages') }}</div>
@foreach($messages as $msg)
<div class="reactivation-card">
    <div class="reactivation-icon">{{ $msg['icon'] ?? '💌' }}</div>
    <div style="flex:1">
        <div class="plan-card-title">{{ $msg['title'] }}</div>
        <div class="reactivation-message-text" id="msg-{{ $loop->index }}">{{ $msg['body'] }}</div>
        <button class="copy-btn" onclick="copyText('msg-{{ $loop->index }}', this)">
            {{ __('ui.copy_message') }}
        </button>
        @if(!empty($msg['target']))
        <span class="badge badge-gray" style="margin-left:6px;font-size:11px">{{ ucfirst(str_replace('_',' ',$msg['target'])) }}</span>
        @endif
    </div>
</div>
@endforeach
@endif

<div style="text-align:center;padding:20px 0 4px;font-size:12px;color:var(--text3)">
    {{ __('ui.generated_at', ['time' => $plan->created_at->diffForHumans()]) }}
</div>

@else

{{-- Empty State --}}
<div class="empty-state">
    <div class="empty-icon">🌱</div>
    <div class="empty-title">{{ __('ui.growth_empty_title') }}</div>
    <div class="empty-sub">{{ __('ui.growth_empty_sub') }}</div>
    <form action="{{ route('growth.generate') }}" method="POST" style="display:inline">
        @csrf
        <button type="submit" class="btn btn-primary" style="padding:14px 32px;font-size:15px">
            {{ __('ui.generate_my_plan') }}
        </button>
    </form>
    <div style="margin-top:16px;font-size:12px;color:var(--text3)">{{ __('ui.takes_10_seconds') }}</div>
</div>

@endif
@endsection

@push('scripts')
<script>
function copyText(id, btn) {
    const text = document.getElementById(id).innerText;
    navigator.clipboard.writeText(text).then(() => {
        btn.innerHTML = '{{ __('ui.copied') }}';
        btn.classList.add('copied');
        setTimeout(() => {
            btn.innerHTML = '{{ __('ui.copy_message') }}';
            btn.classList.remove('copied');
        }, 2000);
    });
}
</script>
@endpush
