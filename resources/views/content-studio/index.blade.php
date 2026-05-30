@extends('layouts.app')

@section('title', __('ui.content_title'))

@push('styles')
<style>
    /* ── Layout ──────────────────────────────────────────────────────── */
    .studio-layout {
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 24px;
        align-items: start;
    }

    /* ── Sidebar panel ───────────────────────────────────────────────── */
    .studio-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        position: sticky;
        top: 84px;
    }
    .studio-panel-header {
        padding: 20px 20px 0;
        border-bottom: 1px solid var(--border);
        padding-bottom: 16px;
        margin-bottom: 20px;
    }
    .studio-panel-title { font-size: 15px; font-weight: 700; margin-bottom: 3px; }
    .studio-panel-sub { font-size: 12px; color: var(--text3); }
    .studio-panel-body { padding: 0 20px 20px; }

    /* ── Type selector ───────────────────────────────────────────────── */
    .type-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; margin-bottom: 20px; }
    .type-option { position: relative; }
    .type-radio {
        position: absolute; opacity: 0; width: 0; height: 0; pointer-events: none;
    }
    .type-label {
        display: flex; flex-direction: column; align-items: center; gap: 4px;
        padding: 10px 6px; border: 1.5px solid var(--border);
        border-radius: var(--radius-sm); cursor: pointer;
        transition: all .15s; text-align: center;
        background: var(--surface);
    }
    .type-label:hover { border-color: var(--accent); background: var(--accent-lt); }
    .type-radio:checked ~ .type-label {
        border-color: var(--accent); background: var(--accent-lt);
        box-shadow: 0 0 0 2px rgba(45,106,79,.15);
    }
    .type-emoji { font-size: 20px; }
    .type-name  { font-size: 11px; font-weight: 600; color: var(--text); }

    .divider { height: 1px; background: var(--border); margin: 16px 0; }

    /* ── Generate btn ────────────────────────────────────────────────── */
    .generate-btn {
        width: 100%; padding: 13px;
        background: var(--accent); color: white;
        border: none; border-radius: var(--radius-sm);
        font-size: 14px; font-weight: 700; cursor: pointer;
        font-family: var(--font);
        transition: background .15s;
        display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .generate-btn:hover { background: #235c41; }
    .generate-btn:disabled { opacity: .6; cursor: not-allowed; }

    /* ── History list ────────────────────────────────────────────────── */
    .history-section { margin-top: 20px; }
    .history-label {
        font-size: 10px; font-weight: 700; letter-spacing: .08em;
        text-transform: uppercase; color: var(--text3); margin-bottom: 8px;
    }
    .history-item {
        display: flex; align-items: center; gap: 10px;
        padding: 8px 10px; border-radius: var(--radius-sm);
        text-decoration: none; color: var(--text);
        font-size: 13px; transition: background .15s; cursor: pointer;
        border: none; background: none; width: 100%; text-align: left;
        font-family: var(--font);
    }
    [dir="rtl"] .history-item { text-align: right; }
    .history-item:hover, .history-item.active { background: var(--bg); }
    .history-item.active { font-weight: 600; }
    .history-dot {
        width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;
        background: var(--accent);
    }
    .history-dot.posts      { background: #3b82f6; }
    .history-dot.stories    { background: #f59e0b; }
    .history-dot.promotions { background: var(--violet); }

    /* ── Output area ─────────────────────────────────────────────────── */
    .studio-output { min-height: 400px; }

    /* ── Tab nav ─────────────────────────────────────────────────────── */
    .tab-nav {
        display: flex; gap: 4px;
        background: var(--bg); border: 1px solid var(--border);
        border-radius: var(--radius-sm); padding: 4px;
        margin-bottom: 20px; width: fit-content;
    }
    .tab-btn {
        padding: 7px 18px; border: none; border-radius: 8px;
        font-size: 13px; font-weight: 600; cursor: pointer;
        font-family: var(--font); color: var(--text2); background: none;
        transition: all .15s;
    }
    .tab-btn.active {
        background: var(--surface); color: var(--text);
        box-shadow: var(--shadow);
    }

    /* ── Content cards ───────────────────────────────────────────────── */
    .content-cards { display: flex; flex-direction: column; gap: 16px; }
    .content-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px;
        box-shadow: var(--shadow);
        transition: transform .15s, box-shadow .15s;
    }
    .content-card:hover { transform: translateY(-1px); box-shadow: var(--shadow-lg); }
    .content-card-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 12px;
    }
    .content-card-platform {
        display: flex; align-items: center; gap: 6px;
        font-size: 11px; font-weight: 600; color: var(--text3);
        text-transform: uppercase; letter-spacing: .05em;
    }
    .platform-dot { width: 6px; height: 6px; border-radius: 50%; background: #3b82f6; }
    .platform-dot.facebook { background: #1877f2; }
    .platform-dot.tiktok   { background: #000; }
    .content-card-text {
        font-size: 14px; color: var(--text); line-height: 1.7;
        white-space: pre-wrap;
    }
    .content-card-footer {
        display: flex; align-items: center; justify-content: space-between;
        margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--border);
    }
    .copy-btn {
        display: inline-flex; align-items: center; gap: 5px;
        font-size: 12px; font-weight: 500; padding: 5px 12px;
        background: var(--bg); border: 1px solid var(--border2);
        border-radius: 8px; cursor: pointer; color: var(--text2);
        transition: all .15s; font-family: var(--font);
    }
    .copy-btn:hover { background: var(--accent-lt); color: var(--accent); border-color: var(--accent); }
    .copy-btn.copied { background: var(--accent-lt); color: var(--accent); border-color: var(--accent); }

    /* ── Story card ──────────────────────────────────────────────────── */
    .story-card {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: var(--radius); padding: 20px;
        box-shadow: var(--shadow); display: flex; gap: 16px;
        margin-bottom: 14px;
    }
    .story-emoji {
        font-size: 32px; width: 52px; height: 52px;
        background: var(--amber-lt); border-radius: 12px;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .story-hook { font-size: 17px; font-weight: 800; letter-spacing: -.3px; margin-bottom: 4px; }
    .story-msg { font-size: 13px; color: var(--text2); line-height: 1.5; margin-bottom: 10px; }
    .story-cta {
        display: inline-flex; align-items: center; gap: 6px;
        background: #0f172a; color: white;
        font-size: 12px; font-weight: 600; padding: 5px 14px; border-radius: 999px;
    }

    /* ── Promo card ──────────────────────────────────────────────────── */
    .promo-card {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: var(--radius); padding: 20px;
        box-shadow: var(--shadow); margin-bottom: 14px;
    }
    .promo-type {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 10px; font-weight: 700; letter-spacing: .08em;
        text-transform: uppercase; padding: 3px 10px; border-radius: 20px;
        margin-bottom: 10px;
    }
    .promo-type.sms    { background: var(--accent-lt); color: var(--accent); }
    .promo-type.social { background: var(--violet-lt); color: var(--violet); }
    .promo-header { font-size: 14px; font-weight: 700; margin-bottom: 10px; }
    .promo-msg {
        font-size: 14px; color: var(--text); line-height: 1.7;
        background: var(--bg); border-radius: var(--radius-sm);
        padding: 14px; white-space: pre-wrap;
    }
    .announcement-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: var(--radius); padding: 24px;
        margin-bottom: 14px; color: white;
    }
    .announcement-label {
        font-size: 10px; font-weight: 700; letter-spacing: .1em;
        text-transform: uppercase; color: #86efac; margin-bottom: 8px;
    }
    .announcement-title { font-size: 17px; font-weight: 800; margin-bottom: 10px; }
    .announcement-msg { font-size: 14px; opacity: .8; line-height: 1.65; }

    /* ── Empty output ────────────────────────────────────────────────── */
    .output-empty {
        text-align: center; padding: 64px 24px;
        background: var(--surface); border: 1px dashed var(--border2);
        border-radius: var(--radius);
    }

    @media (max-width: 900px) {
        .studio-layout { grid-template-columns: 1fr; }
        .studio-panel { position: static; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>{{ __('ui.content_title') }}</h1>
        <p>{{ __('ui.content_subtitle') }}</p>
    </div>
</div>

<div class="studio-layout">

    {{-- LEFT: Generator panel --}}
    <div class="studio-panel">
        <div class="studio-panel-header">
            <div class="studio-panel-title">{{ __('ui.create_new_content') }}</div>
            <div class="studio-panel-sub">{{ __('ui.pick_type_hint') }}</div>
        </div>
        <div class="studio-panel-body">
            <form action="{{ route('content.generate') }}" method="POST" id="gen-form">
                @csrf

                {{-- Type selector --}}
                <div class="form-label" style="margin-bottom:8px">{{ __('ui.content_type') }}</div>
                <div class="type-grid">
                    @foreach(['posts' => ['📸', __('ui.type_posts')], 'stories' => ['⚡', __('ui.type_stories')], 'promotions' => ['🎁', __('ui.type_promos')]] as $val => [$emoji, $label])
                    <div class="type-option">
                        <input type="radio" name="type" id="type-{{ $val }}" value="{{ $val }}" class="type-radio"
                            {{ ($tab === $val) ? 'checked' : '' }}>
                        <label for="type-{{ $val }}" class="type-label">
                            <span class="type-emoji">{{ $emoji }}</span>
                            <span class="type-name">{{ $label }}</span>
                        </label>
                    </div>
                    @endforeach
                </div>

                <div class="divider"></div>

                {{-- Goal --}}
                <div class="form-group">
                    <label class="form-label" for="goal">{{ __('ui.goal_label') }}</label>
                    <select name="goal" id="goal" class="form-control">
                        <option value="increase_sales">{{ __('ui.goal_increase_sales') }}</option>
                        <option value="promote_offer">{{ __('ui.goal_promote_offer') }}</option>
                        <option value="bring_customers">{{ __('ui.goal_bring_back') }}</option>
                        <option value="increase_visits">{{ __('ui.goal_more_visits') }}</option>
                    </select>
                </div>

                {{-- Tone --}}
                <div class="form-group">
                    <label class="form-label" for="tone">{{ __('ui.tone_label') }}</label>
                    <select name="tone" id="tone" class="form-control">
                        <option value="friendly">{{ __('ui.tone_friendly') }}</option>
                        <option value="premium">{{ __('ui.tone_premium') }}</option>
                        <option value="urgent">{{ __('ui.tone_urgent') }}</option>
                    </select>
                </div>

                <button type="submit" class="generate-btn" id="gen-btn">
                    {{ __('ui.generate_content_btn') }}
                </button>
            </form>

            {{-- History --}}
            @if($latest->isNotEmpty())
            <div class="history-section">
                <div class="history-label">{{ __('ui.recent_generations') }}</div>
                @foreach($latest->take(8) as $type => $items)
                    @foreach($items->take(2) as $item)
                    <a href="{{ route('content.index', ['tab' => $item->type, 'gen' => $item->id]) }}"
                       class="history-item {{ $active && $active->id === $item->id ? 'active' : '' }}">
                        <span class="history-dot {{ $item->type }}"></span>
                        {{ $item->getTypeLabel() }} · {{ $item->getGoalLabel() }}
                        <span style="margin-left:auto;font-size:11px;color:var(--text3)">{{ $item->created_at->diffForHumans(null, true) }}</span>
                    </a>
                    @endforeach
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- RIGHT: Output --}}
    <div class="studio-output">
        @if($active)

        {{-- Header --}}
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px">
            <div>
                <div style="font-size:17px;font-weight:700">{{ $active->getTypeLabel() }}</div>
                <div style="font-size:13px;color:var(--text3)">
                    {{ $active->getGoalLabel() }} · {{ $active->getToneLabel() }} · {{ $active->created_at->format('M j, g:ia') }}
                </div>
            </div>
        </div>

        {{-- POSTS --}}
        @if($active->type === 'posts' && !empty($active->json_data['posts']))
        <div class="content-cards">
            @foreach($active->json_data['posts'] as $i => $post)
            <div class="content-card">
                <div class="content-card-header">
                    <div class="content-card-platform">
                        <span class="platform-dot {{ strtolower($post['platform'] ?? 'instagram') === 'facebook' ? 'facebook' : '' }}"></span>
                        {{ $post['platform'] ?? 'Instagram' }}
                    </div>
                    <span style="font-size:20px">{{ $post['emoji'] ?? '' }}</span>
                </div>
                <div class="content-card-text" id="post-{{ $i }}">{{ $post['caption'] }}</div>
                <div class="content-card-footer">
                    <span style="font-size:12px;color:var(--text3)">{{ $i + 1 }} / {{ count($active->json_data['posts']) }}</span>
                    <button class="copy-btn" onclick="copyEl('post-{{ $i }}', this)">{{ __('ui.copy') }}</button>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- STORIES --}}
        @if($active->type === 'stories' && !empty($active->json_data['stories']))
        @foreach($active->json_data['stories'] as $i => $story)
        <div class="story-card">
            <div class="story-emoji">{{ $story['emoji'] ?? '🔥' }}</div>
            <div style="flex:1">
                <div class="story-hook">{{ $story['hook'] }}</div>
                <div class="story-msg" id="story-{{ $i }}">{{ $story['message'] }}</div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                    <span class="story-cta">👆 {{ $story['cta'] }}</span>
                    <button class="copy-btn" onclick="copyStory({{ $i }}, this)" data-hook="{{ $story['hook'] }}" data-msg="{{ $story['message'] }}" data-cta="{{ $story['cta'] }}">{{ __('ui.copy') }}</button>
                </div>
            </div>
        </div>
        @endforeach
        @endif

        {{-- PROMOTIONS --}}
        @if($active->type === 'promotions')
            @if(!empty($active->json_data['promotions']))
            @foreach($active->json_data['promotions'] as $i => $promo)
            <div class="promo-card">
                <div>
                    <span class="promo-type {{ $promo['type'] ?? 'social' }}">
                        {{ strtoupper($promo['type'] ?? 'social') }}
                    </span>
                    <span style="font-size:18px;margin-left:6px">{{ $promo['emoji'] ?? '' }}</span>
                </div>
                <div class="promo-header">{{ $promo['title'] }}</div>
                <div class="promo-msg" id="promo-{{ $i }}">{{ $promo['message'] }}</div>
                <div style="margin-top:12px">
                    <button class="copy-btn" onclick="copyEl('promo-{{ $i }}', this)">{{ __('ui.copy') }}</button>
                </div>
            </div>
            @endforeach
            @endif

            @if(!empty($active->json_data['announcement']))
            @php $ann = $active->json_data['announcement']; @endphp
            <div class="announcement-card">
                <div class="announcement-label">📢 Announcement</div>
                <div class="announcement-title">{{ $ann['title'] ?? '' }}</div>
                <div class="announcement-msg" id="announcement">{{ $ann['message'] ?? '' }}</div>
                <div style="margin-top:16px">
                    <button class="copy-btn" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:white"
                        onclick="copyEl('announcement', this)">{{ __('ui.copy') }}</button>
                </div>
            </div>
            @endif
        @endif

        @else
        {{-- Empty State --}}
        <div class="output-empty">
            <div style="font-size:52px;margin-bottom:16px">✍️</div>
            <div style="font-size:18px;font-weight:700;margin-bottom:8px">{{ __('ui.content_empty_title') }}</div>
            <div style="font-size:14px;color:var(--text2)">{{ __('ui.content_empty_sub') }}</div>
        </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
document.getElementById('gen-form').addEventListener('submit', function() {
    const btn = document.getElementById('gen-btn');
    btn.disabled = true;
    btn.innerHTML = '<span style="display:inline-block;animation:spin 1s linear infinite">⏳</span> {{ __('ui.generating') }}';
});

function copyEl(id, btn) {
    const text = document.getElementById(id).innerText;
    navigator.clipboard.writeText(text).then(() => {
        btn.innerHTML = '{{ __('ui.copied') }}';
        btn.classList.add('copied');
        setTimeout(() => { btn.innerHTML = '{{ __('ui.copy') }}'; btn.classList.remove('copied'); }, 2000);
    });
}

function copyStory(i, btn) {
    const hook = btn.dataset.hook;
    const msg  = btn.dataset.msg;
    const cta  = btn.dataset.cta;
    const text = `${hook}\n\n${msg}\n\n👉 ${cta}`;
    navigator.clipboard.writeText(text).then(() => {
        btn.innerHTML = '{{ __('ui.copied') }}';
        btn.classList.add('copied');
        setTimeout(() => { btn.innerHTML = '{{ __('ui.copy') }}'; btn.classList.remove('copied'); }, 2000);
    });
}

@keyframes spin { to { transform: rotate(360deg); } }
</script>
@endpush
