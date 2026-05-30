@extends('layouts.app')

@section('title', __('ui.new_campaign_title'))

@push('styles')
<style>
    .create-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 24px;
        align-items: start;
    }

    .audience-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 4px; }
    .audience-option { position: relative; }
    .audience-radio { position: absolute; opacity: 0; width: 0; height: 0; pointer-events: none; }
    .audience-label {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 14px; border: 1.5px solid var(--border);
        border-radius: var(--radius-sm); cursor: pointer;
        transition: all .15s; background: var(--surface);
        font-size: 13px; font-weight: 500;
    }
    .audience-label:hover { border-color: var(--accent); background: var(--accent-lt); }
    .audience-radio:checked ~ .audience-label {
        border-color: var(--accent); background: var(--accent-lt);
        box-shadow: 0 0 0 2px rgba(45,106,79,.15);
    }
    .audience-emoji { font-size: 20px; }
    .audience-count { margin-left: auto; font-size: 11px; font-weight: 600; color: var(--text3); }
    [dir="rtl"] .audience-count { margin-left: 0; margin-right: auto; }

    .type-list { display: flex; flex-direction: column; gap: 8px; margin-bottom: 4px; }
    .type-option { position: relative; }
    .type-radio { position: absolute; opacity: 0; width: 0; height: 0; pointer-events: none; }
    .type-label {
        display: flex; align-items: center; gap: 10px;
        padding: 10px 14px; border: 1.5px solid var(--border);
        border-radius: var(--radius-sm); cursor: pointer;
        transition: all .15s; font-size: 13px; background: var(--surface);
    }
    .type-label:hover { border-color: var(--accent); background: var(--accent-lt); }
    .type-radio:checked ~ .type-label {
        border-color: var(--accent); background: var(--accent-lt);
        box-shadow: 0 0 0 2px rgba(45,106,79,.15);
    }

    .char-counter { font-size: 11px; color: var(--text3); float: right; margin-top: 4px; }
    [dir="rtl"] .char-counter { float: left; }
    .char-counter.warn { color: var(--red); }

    /* Preview card */
    .preview-card {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: var(--radius); padding: 20px; box-shadow: var(--shadow);
        position: sticky; top: 84px;
    }
    .preview-title { font-size: 13px; font-weight: 700; color: var(--text3); text-transform: uppercase; letter-spacing: .06em; margin-bottom: 14px; }
    .preview-phone {
        background: #0f172a; border-radius: 16px; padding: 20px 14px;
        margin-bottom: 16px; min-height: 120px;
    }
    .preview-sms-label { font-size: 10px; color: #64748b; margin-bottom: 8px; }
    .preview-bubble {
        background: #1e293b; border-radius: 12px 12px 12px 2px;
        padding: 12px; font-size: 13px; color: #e2e8f0; line-height: 1.55;
        max-width: 90%;
    }
    .preview-empty { font-size: 12px; color: #475569; text-align: center; padding: 20px 0; }

    .tips-box {
        background: var(--accent-lt); border-radius: var(--radius-sm);
        padding: 14px; margin-top: 14px;
    }
    .tips-title { font-size: 12px; font-weight: 700; color: var(--accent); margin-bottom: 8px; }
    .tips-list { list-style: none; display: flex; flex-direction: column; gap: 5px; }
    .tips-list li { font-size: 12px; color: var(--accent); display: flex; gap: 6px; }

    @media (max-width: 900px) {
        .create-layout { grid-template-columns: 1fr; }
        .audience-grid { grid-template-columns: 1fr 1fr; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>{{ __('ui.new_campaign_title') }}</h1>
        <p>{{ __('ui.new_campaign_sub') }}</p>
    </div>
    <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">{{ __('ui.back') }}</a>
</div>

<div class="create-layout">

    {{-- LEFT: Form --}}
    <div>
        <form action="{{ route('campaigns.store') }}" method="POST" id="campaign-form">
            @csrf
            <div class="card">

                {{-- Name --}}
                <div class="form-group">
                    <label class="form-label" for="name">{{ __('ui.campaign_name_label') }} <span style="color:var(--red)">*</span></label>
                    <input type="text" id="name" name="name" class="form-control"
                        value="{{ old('name') }}" placeholder="{{ __('ui.campaign_name_ph') }}"
                        required maxlength="120">
                    @error('name')<p class="form-hint" style="color:var(--red)">{{ $message }}</p>@enderror
                </div>

                {{-- Campaign Type --}}
                <div class="form-group">
                    <label class="form-label">{{ __('ui.campaign_type') }}</label>
                    <div class="type-list">
                        @foreach([
                            'offer'        => ['🎁', __('ui.type_offer_full'),        __('ui.type_offer_hint')],
                            'reactivation' => ['💌', __('ui.type_reactivation_full'), __('ui.type_reactivation_hint')],
                            'vip'          => ['👑', __('ui.type_vip_full'),           __('ui.type_vip_hint')],
                            'announcement' => ['📢', __('ui.type_announcement_full'), __('ui.type_announcement_hint')],
                        ] as $val => [$emoji, $label, $hint])
                        <div class="type-option">
                            <input type="radio" name="type" id="type-{{ $val }}" value="{{ $val }}" class="type-radio"
                                {{ old('type', 'offer') === $val ? 'checked' : '' }}>
                            <label for="type-{{ $val }}" class="type-label">
                                <span class="audience-emoji">{{ $emoji }}</span>
                                <div>
                                    <div style="font-weight:600">{{ $label }}</div>
                                    <div style="font-size:11px;color:var(--text3)">{{ $hint }}</div>
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    @error('type')<p class="form-hint" style="color:var(--red)">{{ $message }}</p>@enderror
                </div>

                {{-- Target Audience --}}
                <div class="form-group">
                    <label class="form-label">{{ __('ui.target_audience') }}</label>
                    <div class="audience-grid">
                        @php
                        $biz = auth()->user()->business;
                        $audiences = [
                            'all'      => ['👥', __('ui.all_customers'),         $biz->customers()->count()],
                            'active'   => ['🟢', __('ui.active_customers_lbl'),  $biz->customers()->where('segment','active')->count()],
                            'inactive' => ['😴', __('ui.inactive_customers'),    $biz->customers()->where('segment','inactive')->count()],
                            'vip'      => ['👑', __('ui.vip_customers'),          $biz->customers()->where('segment','vip')->count()],
                        ];
                        @endphp
                        @foreach($audiences as $val => [$emoji, $label, $count])
                        <div class="audience-option">
                            <input type="radio" name="target_segment" id="seg-{{ $val }}" value="{{ $val }}" class="audience-radio"
                                {{ old('target_segment', 'all') === $val ? 'checked' : '' }}>
                            <label for="seg-{{ $val }}" class="audience-label">
                                <span class="audience-emoji">{{ $emoji }}</span>
                                <div>
                                    <div>{{ $label }}</div>
                                </div>
                                <span class="audience-count">{{ $count }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    @error('target_segment')<p class="form-hint" style="color:var(--red)">{{ $message }}</p>@enderror
                </div>

                {{-- Message --}}
                <div class="form-group">
                    <label class="form-label" for="message">{{ __('ui.campaign_message_label') }} <span style="color:var(--red)">*</span></label>
                    <textarea id="message" name="message" class="form-control" rows="5"
                        placeholder="{{ __('ui.preview_placeholder') }}"
                        required maxlength="600"
                        oninput="updateCounter(this)">{{ old('message') }}</textarea>
                    <div>
                        <span class="form-hint">{{ __('ui.message_hint') }}</span>
                        <span class="char-counter" id="char-count">0 / 600</span>
                    </div>
                    @error('message')<p class="form-hint" style="color:var(--red)">{{ $message }}</p>@enderror
                </div>

                {{-- Optional dates --}}
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="starts_at">{{ __('ui.start_date') }}</label>
                        <input type="date" id="starts_at" name="starts_at" class="form-control" value="{{ old('starts_at') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="ends_at">{{ __('ui.end_date') }}</label>
                        <input type="date" id="ends_at" name="ends_at" class="form-control" value="{{ old('ends_at') }}">
                    </div>
                </div>

                <div style="padding-top:8px;display:flex;gap:10px">
                    <button type="submit" class="btn btn-primary" style="padding:12px 28px">
                        {{ __('ui.launch_campaign') }}
                    </button>
                    <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">{{ __('ui.cancel') }}</a>
                </div>
            </div>
        </form>
    </div>

    {{-- RIGHT: Preview + Tips --}}
    <div>
        <div class="preview-card">
            <div class="preview-title">{{ __('ui.preview_title') }}</div>
            <div class="preview-phone">
                <div class="preview-sms-label">{{ __('ui.sms_preview') }}</div>
                <div class="preview-bubble" id="preview-text">
                    <span class="preview-empty">{{ __('ui.preview_placeholder') }}</span>
                </div>
            </div>
            <div style="font-size:12px;color:var(--text2);line-height:1.55">
                {{ __('ui.message_will_show') }}
            </div>
            <div class="tips-box">
                <div class="tips-title">{{ __('ui.tips_title') }}</div>
                <ul class="tips-list">
                    <li><span>✓</span> {{ __('ui.tip_1') }}</li>
                    <li><span>✓</span> {{ __('ui.tip_2') }}</li>
                    <li><span>✓</span> {{ __('ui.tip_3') }}</li>
                    <li><span>✓</span> {{ __('ui.tip_4') }}</li>
                </ul>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
const msgInput = document.getElementById('message');
const previewEl = document.getElementById('preview-text');
const counterEl = document.getElementById('char-count');

function updatePreview() {
    const val = msgInput.value.trim();
    if (val) {
        previewEl.innerText = val;
        previewEl.style.fontStyle = 'normal';
    } else {
        previewEl.innerHTML = '<span style="color:#475569;font-size:12px">{{ __('ui.preview_placeholder') }}</span>';
    }
}

function updateCounter(el) {
    const len = el.value.length;
    counterEl.textContent = `${len} / 600`;
    counterEl.classList.toggle('warn', len > 500);
    updatePreview();
}

// Initialize
if (msgInput.value) { updateCounter(msgInput); }
msgInput.addEventListener('input', () => updateCounter(msgInput));
</script>
@endpush
