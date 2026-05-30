@extends('layouts.app')
@section('title', __('ui.rewards_title'))

@section('content')

<div class="page-header">
    <div class="page-header-left">
        <h1>{{ __('ui.rewards_title') }}</h1>
        <p>{{ __('ui.rewards_subtitle', ['count' => $rewards->where('is_active', true)->count()]) }}</p>
    </div>
    <button class="btn btn-primary" data-modal="add-reward-modal">+ {{ __('ui.new_reward') }}</button>
</div>

@if($rewards->isNotEmpty())
<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap:14px;">
    @foreach($rewards as $reward)
    <div class="card" style="{{ !$reward->is_active ? 'opacity:.6;' : '' }}">
        <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:12px;">
            <div style="display:flex; align-items:center; gap:12px;">
                <span style="font-size:28px;">{{ $reward->type_emoji }}</span>
                <div>
                    <div style="font-weight:600; font-size:15px;">{{ $reward->name }}</div>
                    <div class="text-xs text-muted" style="margin-top:2px;">{{ $reward->type_label }}</div>
                </div>
            </div>
            <span class="badge {{ $reward->is_active ? 'badge-emerald' : 'badge-gray' }}">
                {{ $reward->is_active ? __('ui.active_label') : __('ui.off_label') }}
            </span>
        </div>

        @if($reward->description)
        <p class="text-sm text-muted" style="margin-top:10px;">{{ $reward->description }}</p>
        @endif

        <div style="display:flex; align-items:center; justify-content:space-between; margin-top:14px; padding-top:14px; border-top:1px solid var(--border);">
            <div>
                <span style="font-size:18px; font-weight:700; font-family:var(--mono);">{{ number_format($reward->points_required) }}</span>
                <span class="text-xs text-muted"> pts</span>
            </div>
            <div style="font-size:12px; color:var(--text3);">{{ __('ui.redeemed_label', ['count' => $reward->times_redeemed]) }}</div>
        </div>

        @if($reward->value_label !== $reward->name)
        <div style="margin-top:8px; padding:8px 12px; background:var(--accent-lt); border-radius:8px;">
            <span style="font-size:13px; color:var(--accent); font-weight:500;">{{ $reward->value_label }}</span>
        </div>
        @endif

        <div style="display:flex; gap:8px; margin-top:12px;">
            <form action="{{ route('rewards.toggle', $reward) }}" method="POST" style="flex:1;">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-secondary btn-sm" style="width:100%;">
                    {{ $reward->is_active ? __('ui.disable_btn') : __('ui.enable_btn') }}
                </button>
            </form>
            <form action="{{ route('rewards.destroy', $reward) }}" method="POST" onsubmit="return confirm('{{ __('ui.delete') }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">{{ __('ui.delete') }}</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="card" style="text-align:center; padding:60px 20px;">
    <div style="font-size:48px; margin-bottom:16px;">🎁</div>
    <h3 style="font-size:18px; margin-bottom:8px;">{{ __('ui.no_rewards') }}</h3>
    <p class="text-muted" style="max-width:300px; margin:0 auto;">{{ __('ui.no_rewards_hint') }}</p>
    <button class="btn btn-primary" style="margin-top:20px;" data-modal="add-reward-modal">+ {{ __('ui.create_reward') }}</button>
</div>
@endif

{{-- Add Reward Modal --}}
<div class="modal-backdrop" id="add-reward-modal">
    <div class="modal">
        <div class="modal-header">
            <h3>{{ __('ui.create_new_reward') }}</h3>
            <button class="modal-close" onclick="closeModal('add-reward-modal')">✕</button>
        </div>
        <form action="{{ route('rewards.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">{{ __('ui.reward_name') }}</label>
                    <input type="text" name="name" class="form-control" placeholder="{{ __('ui.reward_name_ph') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('ui.reward_type') }}</label>
                    <select name="type" class="form-control" id="reward-type-select" required>
                        <option value="free_item">🎁 {{ __('ui.type_free_item') }}</option>
                        <option value="discount">💸 {{ __('ui.type_discount') }}</option>
                        <option value="upgrade">⭐ {{ __('ui.type_upgrade') }}</option>
                    </select>
                </div>

                <div id="discount-fields" style="display:none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">{{ __('ui.discount_value') }}</label>
                            <input type="number" name="discount_value" class="form-control" step="0.01" min="0" placeholder="e.g. 20">
                        </div>
                        <div class="form-group">
                            <label class="form-label">{{ __('ui.discount_type') }}</label>
                            <select name="discount_type" class="form-control">
                                <option value="percentage">{{ __('ui.pct_discount') }}</option>
                                <option value="fixed">{{ __('ui.fixed_discount') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('ui.points_required') }}</label>
                    <input type="number" name="points_required" class="form-control" min="1" placeholder="e.g. 100" required>
                    <p class="form-hint">{{ __('ui.points_required_hint') }}</p>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('ui.description_optional') }}</label>
                    <input type="text" name="description" class="form-control" placeholder="{{ __('ui.brief_description') }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('add-reward-modal')">{{ __('ui.cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('ui.create_reward') }}</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('reward-type-select').addEventListener('change', function() {
    document.getElementById('discount-fields').style.display = this.value === 'discount' ? 'block' : 'none';
});
</script>
@endpush

@endsection
