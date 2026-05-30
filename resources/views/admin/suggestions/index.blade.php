@extends('layouts.admin')
@section('title', __('ui.admin_ai_suggestions'))
@section('breadcrumb', __('ui.admin_ai_suggestions'))

@section('content')

<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start;">

    {{-- Suggestions list --}}
    <div class="card" style="margin-bottom:0;">
        <div class="card-header">
            <h3>{{ __('ui.all_suggestions') }} <span style="font-weight:400;color:var(--text-muted);">({{ $suggestions->total() }})</span></h3>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>{{ __('ui.col_business') }}</th>
                        <th>{{ __('ui.col_type') }}</th>
                        <th>{{ __('ui.col_title_h') }}</th>
                        <th>{{ __('ui.col_status_h') }}</th>
                        <th>{{ __('ui.col_generated') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suggestions as $s)
                    <tr>
                        <td>
                            <a href="{{ route('admin.businesses.show', $s->business_id) }}"
                               style="font-weight:500;color:#0f172a;text-decoration:none;">
                                {{ $s->business?->name ?? '—' }}
                            </a>
                        </td>
                        <td>
                            @php
                                $typeColors = [
                                    'marketing_idea'       => 'badge-violet',
                                    'offer_suggestion'     => 'badge-yellow',
                                    'reactivation_message' => 'badge-red',
                                ];
                                $typeLabels = [
                                    'marketing_idea'       => __('ui.type_marketing_badge'),
                                    'offer_suggestion'     => __('ui.type_offer_b'),
                                    'reactivation_message' => __('ui.type_winback_badge'),
                                ];
                            @endphp
                            <span class="badge {{ $typeColors[$s->type] ?? 'badge-gray' }}">
                                {{ $typeLabels[$s->type] ?? $s->type }}
                            </span>
                        </td>
                        <td>
                            <div style="font-weight:500;">{{ $s->icon }} {{ $s->title }}</div>
                            <div style="font-size:12px;color:var(--text-muted);margin-top:2px;max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $s->body }}
                            </div>
                        </td>
                        <td>
                            @if($s->is_implemented)
                                <span class="badge badge-green">{{ __('ui.status_done') }}</span>
                            @elseif($s->is_dismissed)
                                <span class="badge badge-gray">{{ __('ui.status_dismissed') }}</span>
                            @else
                                <span class="badge badge-blue">{{ __('ui.status_active_s') }}</span>
                            @endif
                        </td>
                        <td style="color:var(--text-muted);font-size:12px;">
                            {{ $s->generated_at ? $s->generated_at->diffForHumans() : '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted);">
                            {{ __('ui.no_suggestions_yet') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suggestions->hasPages())
        <div style="padding:16px 20px;border-top:1px solid var(--border);">
            {{ $suggestions->links() }}
        </div>
        @endif
    </div>

    {{-- Generate for business --}}
    <div class="card" style="margin-bottom:0;">
        <div class="card-header">
            <h3>{{ __('ui.generate_for_business') }}</h3>
        </div>
        <div class="card-body">
            <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px;">
                {{ __('ui.gen_trigger_hint') }}
            </p>
            @foreach($businesses as $biz)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border);">
                <div>
                    <div style="font-size:13px;font-weight:500;">{{ $biz->name }}</div>
                    <div style="font-size:11px;color:var(--text-muted);">
                        {{ $biz->openai_api_key ? __('ui.api_key_set') : __('ui.no_api_key') }}
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.suggestions.generate', $biz) }}">
                    @csrf
                    <button type="submit"
                        class="btn btn-sm {{ $biz->openai_api_key ? 'btn-primary' : 'btn-outline' }}"
                        @if(!$biz->openai_api_key) disabled title="{{ __('ui.no_api_key') }}" @endif>
                        {{ __('ui.generate_btn') }}
                    </button>
                </form>
            </div>
            @endforeach

            @if($businesses->isEmpty())
            <p style="text-align:center;color:var(--text-muted);font-size:13px;padding:16px 0;">
                {{ __('ui.no_biz_suggestions') }}
            </p>
            @endif
        </div>
    </div>
</div>

@endsection
