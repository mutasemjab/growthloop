@extends('layouts.app')

@section('title', __('ui.reels_title'))

@push('styles')
<style>
    .reels-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        align-items: start;
    }

    /* ── Generator card ──────────────────────────────────────────────── */
    .reel-generator {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    .reel-gen-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        padding: 24px;
        color: white;
    }
    .reel-gen-icon { font-size: 32px; margin-bottom: 10px; }
    .reel-gen-title { font-size: 17px; font-weight: 800; margin-bottom: 4px; }
    .reel-gen-sub { font-size: 13px; opacity: .7; }
    .reel-gen-body { padding: 20px; }

    .topic-input-wrap { position: relative; }
    .topic-input-wrap textarea {
        resize: none; min-height: 80px;
    }
    .reel-ideas-chips {
        display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px;
    }
    .idea-chip {
        font-size: 12px; font-weight: 500; padding: 4px 12px;
        background: var(--bg); border: 1px solid var(--border2);
        border-radius: 999px; cursor: pointer; color: var(--text2);
        transition: all .15s; user-select: none;
    }
    .idea-chip:hover { background: var(--accent-lt); color: var(--accent); border-color: var(--accent); }

    .generate-btn {
        width: 100%; padding: 13px;
        background: var(--accent); color: white;
        border: none; border-radius: var(--radius-sm);
        font-size: 14px; font-weight: 700; cursor: pointer;
        font-family: var(--font); margin-top: 16px;
        transition: background .15s;
        display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .generate-btn:hover { background: #235c41; }
    .generate-btn:disabled { opacity: .6; cursor: not-allowed; }

    /* ── Script history ---------------------------------------------- */
    .script-history { margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border); }
    .history-label {
        font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase;
        color: var(--text3); margin-bottom: 10px;
    }
    .script-thumb {
        display: flex; align-items: center; gap: 10px; padding: 9px 10px;
        border-radius: var(--radius-sm); cursor: pointer; text-decoration: none;
        color: var(--text); font-size: 13px; transition: background .15s;
    }
    .script-thumb:hover, .script-thumb.active { background: var(--bg); }
    .script-thumb.active { font-weight: 600; color: var(--accent); }
    .script-thumb-icon {
        width: 34px; height: 34px; background: #0f172a; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; flex-shrink: 0;
    }
    .script-topic { font-size: 13px; font-weight: 500; }
    .script-time  { font-size: 11px; color: var(--text3); margin-top: 1px; }

    /* ── Script output ───────────────────────────────────────────────── */
    .reel-script {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    /* Hook banner */
    .hook-banner {
        background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
        padding: 20px 24px; color: white;
    }
    .hook-label {
        font-size: 10px; font-weight: 700; letter-spacing: .1em;
        text-transform: uppercase; opacity: .7; margin-bottom: 6px;
    }
    .hook-text { font-size: 24px; font-weight: 900; letter-spacing: -.5px; }
    .hook-sub { font-size: 12px; opacity: .65; margin-top: 4px; }

    /* Scenes */
    .scenes-section { padding: 20px 24px; border-bottom: 1px solid var(--border); }
    .scenes-title {
        font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase;
        color: var(--text3); margin-bottom: 14px;
    }
    .scene {
        display: flex; gap: 14px; margin-bottom: 14px;
        padding-bottom: 14px; border-bottom: 1px solid var(--border);
    }
    .scene:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: none; }
    .scene-num {
        width: 28px; height: 28px; background: #0f172a; color: white;
        border-radius: 8px; display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700; flex-shrink: 0; margin-top: 2px;
    }
    .scene-desc { font-size: 13px; color: var(--text2); line-height: 1.5; margin-bottom: 6px; }
    .scene-overlay {
        display: inline-flex; align-items: center; gap: 5px;
        background: var(--bg); border: 1px solid var(--border);
        border-radius: 6px; padding: 3px 10px;
        font-size: 12px; font-weight: 600; color: var(--text);
    }
    .scene-duration {
        font-size: 11px; color: var(--text3);
        background: var(--surface2); padding: 2px 8px; border-radius: 20px;
        margin-left: 6px;
    }

    /* Caption + Hashtags + CTA */
    .script-footer { padding: 20px 24px; }
    .footer-section { margin-bottom: 20px; }
    .footer-section:last-child { margin-bottom: 0; }
    .footer-section-title {
        font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase;
        color: var(--text3); margin-bottom: 10px;
    }
    .caption-text {
        font-size: 14px; color: var(--text); line-height: 1.7;
        background: var(--bg); border-radius: var(--radius-sm); padding: 14px;
        white-space: pre-wrap;
    }
    .hashtag-chips { display: flex; flex-wrap: wrap; gap: 6px; }
    .hashtag-chip {
        font-size: 12px; font-weight: 600; padding: 4px 12px;
        background: var(--violet-lt); color: var(--violet);
        border-radius: 999px;
    }
    .cta-box {
        background: var(--accent-lt); border-radius: var(--radius-sm); padding: 14px;
        font-size: 14px; font-weight: 600; color: var(--accent);
        display: flex; align-items: center; gap: 8px;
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

    /* Empty output */
    .reel-empty {
        padding: 64px 24px; text-align: center;
        border: 1px dashed var(--border2); border-radius: var(--radius);
    }

    @media (max-width: 900px) {
        .reels-layout { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>{{ __('ui.reels_title') }}</h1>
        <p>{{ __('ui.reels_subtitle') }}</p>
    </div>
</div>

<div class="reels-layout">

    {{-- LEFT: Generator --}}
    <div>
        <div class="reel-generator">
            <div class="reel-gen-header">
                <div class="reel-gen-icon">🎬</div>
                <div class="reel-gen-title">{{ __('ui.create_reel_script') }}</div>
                <div class="reel-gen-sub">{{ __('ui.reel_gen_sub') }}</div>
            </div>
            <div class="reel-gen-body">
                <form action="{{ route('reels.generate') }}" method="POST" id="reel-form">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="topic">{{ __('ui.reel_topic_label') }}</label>
                        <textarea name="topic" id="topic" class="form-control" rows="3"
                            placeholder="{{ __('ui.reel_topic_ph') }}"
                            required maxlength="120">{{ old('topic') }}</textarea>
                        <div class="form-hint">{{ __('ui.reel_topic_hint') }}</div>
                    </div>

                    {{-- Quick ideas --}}
                    <div style="font-size:12px;font-weight:600;color:var(--text3);margin-bottom:6px">{{ __('ui.quick_ideas') }}</div>
                    <div class="reel-ideas-chips">
                        @foreach([__('ui.reel_idea_1'), __('ui.reel_idea_2'), __('ui.reel_idea_3'), __('ui.reel_idea_4'), __('ui.reel_idea_5'), __('ui.reel_idea_6')] as $idea)
                        <span class="idea-chip" onclick="document.getElementById('topic').value='{{ $idea }}'">
                            {{ $idea }}
                        </span>
                        @endforeach
                    </div>

                    <button type="submit" class="generate-btn" id="reel-btn">
                        {{ __('ui.generate_reel_btn') }}
                    </button>
                </form>

                {{-- History --}}
                @if($scripts->isNotEmpty())
                <div class="script-history">
                    <div class="history-label">{{ __('ui.recent_scripts') }}</div>
                    @foreach($scripts as $script)
                    <a href="{{ route('reels.index', ['script' => $script->id]) }}"
                       class="script-thumb {{ $active && $active->id === $script->id ? 'active' : '' }}">
                        <div class="script-thumb-icon">🎬</div>
                        <div>
                            <div class="script-topic">{{ $script->topic ?: __('ui.reels_title') }}</div>
                            <div class="script-time">{{ $script->created_at->diffForHumans() }}</div>
                        </div>
                    </a>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- RIGHT: Script output --}}
    <div>
        @if($active)
        <div class="reel-script">

            {{-- Hook --}}
            <div class="hook-banner">
                <div class="hook-label">{{ __('ui.hook_label') }}</div>
                <div class="hook-text">"{{ $active->hook }}"</div>
                <div class="hook-sub">{{ __('ui.hook_sub') }}</div>
            </div>

            {{-- Scenes --}}
            <div class="scenes-section">
                <div class="scenes-title">{{ __('ui.scene_breakdown') }}</div>
                @foreach($active->scenes as $scene)
                <div class="scene">
                    <div class="scene-num">{{ $scene['number'] ?? $loop->iteration }}</div>
                    <div>
                        <div class="scene-desc">{{ $scene['description'] }}</div>
                        <div>
                            <span class="scene-overlay">
                                💬 "{{ $scene['text_overlay'] }}"
                            </span>
                            <span class="scene-duration">{{ $scene['duration'] ?? '' }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Caption, Hashtags, CTA --}}
            <div class="script-footer">

                {{-- Caption --}}
                <div class="footer-section">
                    <div class="footer-section-title">{{ __('ui.caption_label') }}</div>
                    <div class="caption-text" id="reel-caption">{{ $active->caption }}</div>
                    <div style="margin-top:8px">
                        <button class="copy-btn" onclick="copyEl('reel-caption', this)">{{ __('ui.copy_caption') }}</button>
                    </div>
                </div>

                {{-- Hashtags --}}
                @if($active->hashtags)
                <div class="footer-section">
                    <div class="footer-section-title">{{ __('ui.hashtags_label') }}</div>
                    <div class="hashtag-chips" id="hashtag-area">
                        @foreach($active->hashtags as $tag)
                        <span class="hashtag-chip">#{{ $tag }}</span>
                        @endforeach
                    </div>
                    <div style="margin-top:10px">
                        <button class="copy-btn" onclick="copyHashtags(this)">{{ __('ui.copy_hashtags') }}</button>
                    </div>
                </div>
                @endif

                {{-- CTA --}}
                @if($active->cta)
                <div class="footer-section">
                    <div class="footer-section-title">{{ __('ui.cta_label') }}</div>
                    <div class="cta-box">
                        <span>🎬</span>
                        <span id="reel-cta">{{ $active->cta }}</span>
                    </div>
                </div>
                @endif

                {{-- Copy all --}}
                <div style="padding-top:16px;border-top:1px solid var(--border)">
                    <button class="btn btn-primary btn-sm" onclick="copyFullScript()">
                        {{ __('ui.copy_full_script') }}
                    </button>
                    <span style="font-size:11px;color:var(--text3);margin-left:10px">{{ __('ui.topic_label', ['topic' => $active->topic]) }}</span>
                </div>

            </div>
        </div>

        @else
        <div class="reel-empty">
            <div style="font-size:52px;margin-bottom:16px">🎬</div>
            <div style="font-size:18px;font-weight:700;margin-bottom:8px">{{ __('ui.reel_empty_title') }}</div>
            <div style="font-size:14px;color:var(--text2)">{{ __('ui.reel_empty_sub') }}</div>
        </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
document.getElementById('reel-form').addEventListener('submit', function() {
    const btn = document.getElementById('reel-btn');
    btn.disabled = true;
    btn.innerHTML = '⏳ {{ __('ui.generating') }}';
});

function copyEl(id, btn) {
    const text = document.getElementById(id).innerText;
    navigator.clipboard.writeText(text).then(() => {
        btn.innerHTML = '{{ __('ui.copied') }}';
        btn.classList.add('copied');
        setTimeout(() => { btn.innerHTML = '{{ __('ui.copy_caption') }}'; btn.classList.remove('copied'); }, 2000);
    });
}

function copyHashtags(btn) {
    const chips = document.querySelectorAll('#hashtag-area .hashtag-chip');
    const text  = Array.from(chips).map(c => c.innerText).join(' ');
    navigator.clipboard.writeText(text).then(() => {
        btn.innerHTML = '{{ __('ui.copied') }}';
        btn.classList.add('copied');
        setTimeout(() => { btn.innerHTML = '{{ __('ui.copy_hashtags') }}'; btn.classList.remove('copied'); }, 2000);
    });
}

function copyFullScript() {
    const hook     = document.querySelector('.hook-text')?.innerText ?? '';
    const scenes   = Array.from(document.querySelectorAll('.scene')).map((s, i) => {
        const desc    = s.querySelector('.scene-desc')?.innerText ?? '';
        const overlay = s.querySelector('.scene-overlay')?.innerText ?? '';
        const dur     = s.querySelector('.scene-duration')?.innerText ?? '';
        return `Scene ${i+1} (${dur}): ${desc}\nOverlay: ${overlay}`;
    }).join('\n\n');
    const caption  = document.getElementById('reel-caption')?.innerText ?? '';
    const hashtags = Array.from(document.querySelectorAll('#hashtag-area .hashtag-chip')).map(c => c.innerText).join(' ');
    const cta      = document.getElementById('reel-cta')?.innerText ?? '';

    const full = `HOOK:\n"${hook}"\n\nSCENES:\n${scenes}\n\nCAPTION:\n${caption}\n\nHASHTAGS:\n${hashtags}\n\nCTA:\n${cta}`;
    navigator.clipboard.writeText(full);
}
</script>
@endpush
