@extends('layouts.admin')
@section('title', __('ui.all_users_h'))
@section('breadcrumb', __('ui.admin_users'))

@section('content')

<div class="card">
    <div class="card-header">
        <h3>{{ __('ui.all_users_h') }} <span style="font-weight:400;color:var(--text-muted);">({{ $users->total() }})</span></h3>
    </div>
    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>{{ __('ui.col_name') }}</th>
                    <th>{{ __('ui.col_email') }}</th>
                    <th>{{ __('ui.col_business') }}</th>
                    <th>{{ __('ui.col_role') }}</th>
                    <th>{{ __('ui.col_joined') }}</th>
                    <th>{{ __('ui.col_actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td style="font-weight:500;">
                        {{ $user->name }}
                        @if($user->id === auth()->id())
                            <span class="badge badge-blue" style="font-size:10px;margin-left:6px;">{{ __('ui.you_badge') }}</span>
                        @endif
                    </td>
                    <td style="color:var(--text-muted);">{{ $user->email }}</td>
                    <td>
                        @if($user->business)
                            <a href="{{ route('admin.businesses.show', $user->business) }}"
                               style="color:var(--accent);text-decoration:none;font-size:13px;">
                                {{ $user->business->name }}
                            </a>
                        @else
                            <span style="color:var(--text-muted);font-size:13px;">{{ __('ui.no_business') }}</span>
                        @endif
                    </td>
                    <td>
                        @if($user->is_admin)
                            <span class="badge badge-violet">{{ __('ui.role_admin') }}</span>
                        @else
                            <span class="badge badge-gray">{{ __('ui.role_merchant') }}</span>
                        @endif
                    </td>
                    <td style="color:var(--text-muted);">{{ $user->created_at->format('M j, Y') }}</td>
                    <td>
                        @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.update', $user) }}" style="display:inline;">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="btn btn-sm {{ $user->is_admin ? 'btn-danger' : 'btn-outline' }}"
                                onclick="return confirm('{{ $user->is_admin ? __('ui.revoke_admin_from', ['name' => $user->name]) : __('ui.grant_admin_to', ['name' => $user->name]) }}')">
                                {{ $user->is_admin ? __('ui.revoke_admin') : __('ui.make_admin') }}
                            </button>
                        </form>
                        @else
                        <span style="font-size:12px;color:var(--text-muted);">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted);">{{ __('ui.no_users') }}</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div style="padding:16px 20px;border-top:1px solid var(--border);">
        {{ $users->links() }}
    </div>
    @endif
</div>

@endsection
