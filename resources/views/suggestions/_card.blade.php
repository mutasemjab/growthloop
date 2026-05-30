@php
$isModel = is_object($suggestion) && method_exists($suggestion, 'getAttribute');
$title   = $isModel ? $suggestion->title : (is_object($suggestion) ? $suggestion->title : $suggestion['title']);
$body    = $isModel ? $suggestion->body  : (is_object($suggestion) ? $suggestion->body  : $suggestion['body']);
$icon    = $isModel ? $suggestion->icon  : (is_object($suggestion) ? $suggestion->icon  : ($suggestion['icon'] ?? '💡'));
$id      = $isModel ? $suggestion->id    : null;

$colorMap = [
    'violet' => ['bg' => 'var(--violet-lt)', 'text' => 'var(--violet)'],
    'amber'  => ['bg' => 'var(--amber-lt)',  'text' => '#92400e'],
    'rose'   => ['bg' => 'var(--rose-lt)',   'text' => 'var(--rose)'],
];
$c = $colorMap[$color ?? 'violet'];
@endphp

<div class="card" style="border-top: 3px solid {{ $c['bg'] }};">
    <div style="display:flex; gap:12px; align-items:flex-start;">
        <span style="font-size:26px; line-height:1.3; flex-shrink:0;">{{ $icon }}</span>
        <div style="flex:1;">
            <h4 style="font-size:14px; font-weight:600; margin-bottom:5px;">{{ $title }}</h4>
            <p class="text-sm text-muted">{{ $body }}</p>

            @if($id)
            <div style="display:flex; gap:8px; margin-top:12px;">
                <form action="{{ route('suggestions.implement', $id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-xs" style="background:{{ $c['bg'] }}; color:{{ $c['text'] }}; border:none;">
                        {{ __('ui.implement_btn') }}
                    </button>
                </form>
                <form action="{{ route('suggestions.dismiss', $id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-xs btn-ghost" style="color:var(--text3);">{{ __('ui.dismiss_btn') }}</button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
