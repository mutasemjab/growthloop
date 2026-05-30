@extends('layouts.app')
@section('title', __('ui.suggestions_title'))

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>✨ {{ __('ui.suggestions_title') }}</h1>
        <p>{{ __('ui.suggestions_subtitle', ['business' => $business->name]) }}</p>
    </div>
    <div style="display:flex; gap:10px; align-items:center;">
        @if($implemented > 0)
        <span class="badge badge-emerald">{{ __('ui.implemented_count', ['count' => $implemented]) }}</span>
        @endif
        <form action="{{ route('suggestions.refresh') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm">🔄 {{ __('ui.refresh_ideas') }}</button>
        </form>
    </div>
</div>

@if($useFallback)
<div class="alert alert-success" style="background:var(--violet-lt); border-color:#c4b5fd; color:var(--violet);">
    {{ __('ui.fallback_suggestion_text') }}
</div>
@endif

{{-- Section: Marketing Ideas --}}
@if(isset($suggestions['marketing_idea']) && $suggestions['marketing_idea']->isNotEmpty())
<div style="margin-bottom:28px;">
    <h2 style="font-size:16px; font-weight:600; margin-bottom:14px; display:flex; align-items:center; gap:8px;">
        <span style="background:var(--violet-lt); color:var(--violet); width:32px; height:32px; border-radius:8px; display:grid; place-items:center;">💡</span>
        {{ __('ui.type_marketing') }}
    </h2>
    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap:14px;">
        @foreach($suggestions['marketing_idea'] as $s)
        @include('suggestions._card', ['suggestion' => $s, 'color' => 'violet'])
        @endforeach
    </div>
</div>
@endif

{{-- Section: Offer Ideas --}}
@if(isset($suggestions['offer_suggestion']) && $suggestions['offer_suggestion']->isNotEmpty())
<div style="margin-bottom:28px;">
    <h2 style="font-size:16px; font-weight:600; margin-bottom:14px; display:flex; align-items:center; gap:8px;">
        <span style="background:var(--amber-lt); color:#92400e; width:32px; height:32px; border-radius:8px; display:grid; place-items:center;">🎁</span>
        {{ __('ui.type_offers') }}
    </h2>
    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap:14px;">
        @foreach($suggestions['offer_suggestion'] as $s)
        @include('suggestions._card', ['suggestion' => $s, 'color' => 'amber'])
        @endforeach
    </div>
</div>
@endif

{{-- Section: Win-Back Tips --}}
@if(isset($suggestions['reactivation_message']) && $suggestions['reactivation_message']->isNotEmpty())
<div style="margin-bottom:28px;">
    <h2 style="font-size:16px; font-weight:600; margin-bottom:14px; display:flex; align-items:center; gap:8px;">
        <span style="background:var(--rose-lt); color:var(--rose); width:32px; height:32px; border-radius:8px; display:grid; place-items:center;">💌</span>
        {{ __('ui.type_winback') }}
    </h2>
    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap:14px;">
        @foreach($suggestions['reactivation_message'] as $s)
        @include('suggestions._card', ['suggestion' => $s, 'color' => 'rose'])
        @endforeach
    </div>
</div>
@endif

{{-- Settings CTA if no OpenAI key --}}
@if(!$business->openai_api_key && !config('services.openai.key'))
<div class="card" style="border:2px dashed var(--border2); background:var(--bg); margin-top:16px;">
    <div style="text-align:center; padding:20px;">
        <div style="font-size:40px; margin-bottom:12px;">🤖</div>
        <h3 style="font-size:17px; font-weight:600; margin-bottom:6px;">{{ __('ui.no_suggestions_title') }}</h3>
        <p class="text-muted text-sm" style="max-width:400px; margin:0 auto 16px;">
            {{ __('ui.no_suggestions_hint') }}
        </p>
        <a href="{{ route('business.settings') }}" class="btn btn-primary btn-sm">{{ __('ui.go_to_settings') }}</a>
    </div>
</div>
@endif

@endsection
