@extends('layouts.app')
@section('title', __('ui.customers_title'))

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>{{ __('ui.customers_title') }}</h1>
        <p>{{ __('ui.customers_subtitle', ['count' => $counts['all']]) }}</p>
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">+ {{ __('ui.add_customer') }}</a>
</div>

{{-- Segment Tabs --}}
<div style="display:flex; gap:6px; margin-bottom:20px; flex-wrap:wrap;">
    @foreach(['all' => __('ui.filter_all'), 'active' => '🟢 ' . __('ui.filter_active'), 'vip' => '💎 ' . __('ui.filter_vip'), 'inactive' => '😴 ' . __('ui.filter_inactive')] as $seg => $label)
    <a href="{{ route('customers.index', ['segment' => $seg, 'search' => $search]) }}"
       class="btn btn-sm {{ $segment === $seg ? 'btn-primary' : 'btn-secondary' }}">
        {{ $label }}
        <span style="opacity:.7; font-size:11px;">{{ $counts[$seg] }}</span>
    </a>
    @endforeach
</div>

{{-- Search --}}
<div class="card mb-16" style="margin-bottom:16px;">
    <form method="GET" action="{{ route('customers.index') }}" style="display:flex; gap:10px;">
        <input type="hidden" name="segment" value="{{ $segment }}">
        <input type="text" name="search" class="form-control" placeholder="{{ __('ui.search_placeholder') }}" value="{{ $search }}" style="flex:1;">
        <button type="submit" class="btn btn-secondary">{{ __('ui.search_btn') }}</button>
        @if($search)
        <a href="{{ route('customers.index', ['segment' => $segment]) }}" class="btn btn-ghost">{{ __('ui.clear_btn') }}</a>
        @endif
    </form>
</div>

{{-- Customers Table --}}
<div class="card">
    @if($customers->isNotEmpty())
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>{{ __('ui.col_customer') }}</th>
                    <th>{{ __('ui.col_segment') }}</th>
                    <th>{{ __('ui.col_points') }}</th>
                    <th>{{ __('ui.col_visits') }}</th>
                    <th>{{ __('ui.col_last_visit') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                <tr>
                    <td>
                        <div style="font-weight:600;">{{ $customer->name }}</div>
                        <div class="text-xs text-muted">{{ $customer->phone }}</div>
                        @if($customer->email)
                        <div class="text-xs text-muted">{{ $customer->email }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $customer->segment_color }}">
                            {{ $customer->segment_label }}
                        </span>
                    </td>
                    <td>
                        <span style="font-family:var(--mono); font-weight:600; font-size:15px;">
                            {{ number_format($customer->total_points) }}
                        </span>
                        <div class="text-xs text-muted">{{ number_format($customer->lifetime_points) }} {{ __('ui.lifetime_points') }}</div>
                    </td>
                    <td style="font-family:var(--mono);">{{ $customer->total_visits }}</td>
                    <td class="text-muted text-sm">
                        {{ $customer->last_visit_at ? $customer->last_visit_at->diffForHumans() : __('ui.never') }}
                    </td>
                    <td>
                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-secondary btn-xs">{{ __('ui.view') }} →</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($customers->hasPages())
    <div style="padding: 16px; border-top: 1px solid var(--border); display:flex; justify-content:center;">
        {{ $customers->links() }}
    </div>
    @endif

    @else
    <div style="text-align:center; padding: 60px 20px;">
        <div style="font-size:48px; margin-bottom:16px;">👥</div>
        <h3 style="font-size:18px; margin-bottom:8px;">{{ __('ui.no_customers') }}</h3>
        <p class="text-muted">{{ __('ui.no_customers_hint') }}</p>
        <div style="display:flex; gap:10px; justify-content:center; margin-top:20px;">
            <a href="{{ route('customers.create') }}" class="btn btn-primary">+ {{ __('ui.add_customer') }}</a>
            <a href="{{ route('qr.index') }}" class="btn btn-secondary">{{ __('ui.get_qr') }}</a>
        </div>
    </div>
    @endif
</div>

@endsection
