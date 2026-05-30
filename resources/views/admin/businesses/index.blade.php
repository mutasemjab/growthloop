@extends('layouts.admin')
@section('title', __('ui.all_businesses_h'))
@section('breadcrumb', __('ui.admin_businesses'))

@section('content')

<div class="card">
    <div class="card-header">
        <h3>{{ __('ui.all_businesses_h') }} <span style="font-weight:400;color:var(--text-muted);">({{ $businesses->total() }})</span></h3>
    </div>
    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>{{ __('ui.col_business') }}</th>
                    <th>{{ __('ui.col_owner') }}</th>
                    <th>{{ __('ui.col_category') }}</th>
                    <th>{{ __('ui.col_city') }}</th>
                    <th>{{ __('ui.col_customers_h') }}</th>
                    <th>{{ __('ui.col_rewards_h') }}</th>
                    <th>{{ __('ui.col_status_h') }}</th>
                    <th>{{ __('ui.col_created_h') }}</th>
                    <th>{{ __('ui.col_actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($businesses as $biz)
                <tr>
                    <td>
                        <div style="font-weight:600;">{{ $biz->name }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">{{ $biz->slug }}</div>
                    </td>
                    <td style="color:var(--text-muted);">{{ $biz->user?->email ?? '—' }}</td>
                    <td><span class="badge badge-blue">{{ ucfirst($biz->category) }}</span></td>
                    <td style="color:var(--text-muted);">{{ $biz->city ?: '—' }}</td>
                    <td>{{ $biz->customers_count }}</td>
                    <td>{{ $biz->rewards_count }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.businesses.update', $biz) }}" style="display:inline;">
                            @csrf @method('PATCH')
                            <input type="hidden" name="is_active" value="{{ $biz->is_active ? 0 : 1 }}">
                            <button type="submit" class="badge {{ $biz->is_active ? 'badge-green' : 'badge-red' }}"
                                style="cursor:pointer;border:none;">
                                {{ $biz->is_active ? __('ui.status_active_badge') : __('ui.status_inactive_badge') }}
                            </button>
                        </form>
                    </td>
                    <td style="color:var(--text-muted);">{{ $biz->created_at->format('M j, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.businesses.show', $biz) }}" class="btn btn-outline btn-sm">{{ __('ui.view') }}</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:40px;color:var(--text-muted);">
                        {{ __('ui.no_businesses_reg') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($businesses->hasPages())
    <div style="padding:16px 20px;border-top:1px solid var(--border);">
        {{ $businesses->links() }}
    </div>
    @endif
</div>

@endsection
