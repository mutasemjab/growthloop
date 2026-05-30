{{-- customers/show.blade.php --}}
@extends('layouts.app')
@section('title', $customer->name)

@section('content')

<div style="max-width: 860px;">

    {{-- Back --}}
    <a href="{{ route('customers.index') }}" class="btn btn-ghost btn-sm" style="margin-bottom:16px;">{{ __('ui.back_to_customers') }}</a>

    {{-- Profile Header --}}
    <div class="card mb-16" style="margin-bottom:16px;">
        <div style="display:flex; align-items:center; gap:20px; flex-wrap:wrap;">
            <div style="width:64px; height:64px; background:var(--accent-lt); border-radius:50%; display:grid; place-items:center; font-size:26px; flex-shrink:0;">
                {{ mb_substr($customer->name, 0, 1) }}
            </div>
            <div style="flex:1;">
                <h2 style="font-size:20px; font-weight:700; letter-spacing:-.4px;">{{ $customer->name }}</h2>
                <div style="display:flex; gap:12px; margin-top:4px; flex-wrap:wrap;">
                    @if($customer->phone)
                    <span class="text-sm text-muted">📱 {{ $customer->phone }}</span>
                    @endif
                    @if($customer->email)
                    <span class="text-sm text-muted">✉️ {{ $customer->email }}</span>
                    @endif
                    <span class="badge badge-{{ $customer->segment_color }}">{{ $customer->segment_label }}</span>
                </div>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button onclick="openModal('add-points-modal')" class="btn btn-primary btn-sm">+ {{ __('ui.add_points') }}</button>
                <button onclick="openModal('redeem-modal')" class="btn btn-secondary btn-sm">🎁 {{ __('ui.redeem') }}</button>
            </div>
        </div>

        {{-- Stats Row --}}
        <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:1px; background:var(--border); border-radius:12px; overflow:hidden; margin-top:20px;">
            @foreach([
                ['label' => __('ui.current_points'), 'value' => number_format($customer->total_points), 'color' => 'var(--accent)'],
                ['label' => __('ui.lifetime_points'), 'value' => number_format($customer->lifetime_points), 'color' => 'var(--text)'],
                ['label' => __('ui.total_visits'), 'value' => $customer->total_visits, 'color' => 'var(--text)'],
                ['label' => __('ui.days_since_visit'), 'value' => $customer->days_since_visit === 9999 ? '—' : $customer->days_since_visit, 'color' => 'var(--text2)'],
            ] as $stat)
            <div style="background:var(--surface); padding:16px; text-align:center;">
                <div style="font-size:22px; font-weight:700; color:{{ $stat['color'] }}; font-family:var(--mono);">{{ $stat['value'] }}</div>
                <div class="text-xs text-muted" style="margin-top:4px;">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Transaction History --}}
    <div class="card">
        <div class="card-title" style="margin-bottom:16px;">{{ __('ui.transaction_history') }}</div>
        @if($transactions->isNotEmpty())
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>{{ __('ui.col_type') }}</th>
                        <th>{{ __('ui.col_points') }}</th>
                        <th>{{ __('ui.col_note') }}</th>
                        <th>{{ __('ui.col_date') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $tx)
                    <tr>
                        <td>
                            <span class="badge badge-{{ $tx->is_positive ? 'emerald' : 'rose' }}">{{ $tx->type_label }}</span>
                        </td>
                        <td style="font-family:var(--mono); font-weight:600; color:{{ $tx->is_positive ? 'var(--accent)' : 'var(--red)' }};">
                            {{ $tx->is_positive ? '+' : '' }}{{ number_format($tx->points) }}
                        </td>
                        <td class="text-sm text-muted">{{ $tx->note ?? ($tx->reward?->name ?? '—') }}</td>
                        <td class="text-sm text-muted">{{ $tx->created_at->format('M d, Y · g:i a') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $transactions->links() }}
        @else
        <p class="text-muted" style="text-align:center; padding:30px;">{{ __('ui.no_transactions') }}</p>
        @endif
    </div>
</div>

{{-- Add Points Modal --}}
<div class="modal-backdrop" id="add-points-modal">
    <div class="modal">
        <div class="modal-header">
            <h3>{{ __('ui.add_points_to', ['name' => $customer->name]) }}</h3>
            <button class="modal-close" onclick="closeModal('add-points-modal')">✕</button>
        </div>
        <form action="{{ route('customers.points', $customer) }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">{{ __('ui.points_to_add') }}</label>
                    <input type="number" name="points" class="form-control" min="1" max="10000" placeholder="e.g. 50" required>
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('ui.purchase_amount') }}</label>
                    <input type="number" name="purchase_amount" class="form-control" step="0.01" min="0" placeholder="0.00">
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('ui.note_optional') }}</label>
                    <input type="text" name="note" class="form-control" placeholder="{{ __('ui.note_placeholder') }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('add-points-modal')">{{ __('ui.cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('ui.add_points') }}</button>
            </div>
        </form>
    </div>
</div>

{{-- Redeem Modal --}}
<div class="modal-backdrop" id="redeem-modal">
    <div class="modal">
        <div class="modal-header">
            <h3>{{ __('ui.redeem_reward') }}</h3>
            <button class="modal-close" onclick="closeModal('redeem-modal')">✕</button>
        </div>
        <form action="{{ route('customers.redeem', $customer) }}" method="POST">
            @csrf
            <div class="modal-body">
                <p class="text-sm text-muted" style="margin-bottom:14px;">
                    {{ $customer->name }} — {{ __('ui.has_points', ['points' => number_format($customer->total_points)]) }}
                </p>
                @forelse($rewards as $reward)
                <label style="display:flex; align-items:center; gap:12px; padding:12px; border:1px solid var(--border); border-radius:10px; margin-bottom:8px; cursor:pointer; {{ $customer->canRedeem($reward) ? '' : 'opacity:.5;' }}">
                    <input type="radio" name="reward_id" value="{{ $reward->id }}" {{ !$customer->canRedeem($reward) ? 'disabled' : '' }}>
                    <span style="font-size:20px;">{{ $reward->type_emoji }}</span>
                    <div style="flex:1;">
                        <div style="font-weight:600; font-size:14px;">{{ $reward->name }}</div>
                        <div class="text-xs text-muted">{{ $reward->value_label }} · {{ __('ui.pts_required', ['pts' => number_format($reward->points_required)]) }}</div>
                    </div>
                </label>
                @empty
                <p class="text-muted text-sm">{{ __('ui.no_active_rewards') }}</p>
                @endforelse
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('redeem-modal')">{{ __('ui.cancel') }}</button>
                <button type="submit" class="btn btn-primary" {{ $rewards->isEmpty() ? 'disabled' : '' }}>{{ __('ui.redeem') }}</button>
            </div>
        </form>
    </div>
</div>

@endsection
