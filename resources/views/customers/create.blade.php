@extends('layouts.app')
@section('title', __('ui.add_new_customer'))

@section('content')

<div style="max-width: 520px; margin: 0 auto;">
    <a href="{{ route('customers.index') }}" class="btn btn-ghost btn-sm" style="margin-bottom:20px;">{{ __('ui.back') }}</a>

    <div class="card">
        <div style="margin-bottom:24px;">
            <h2 style="font-size:20px; font-weight:700;">{{ __('ui.add_new_customer') }}</h2>
            <p class="text-muted text-sm mt-4">{{ __('ui.add_new_customer_hint') }}</p>
        </div>

        <form action="{{ route('customers.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('ui.full_name') }}</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="{{ __('ui.customer_name_ph') }}" required>
                @error('name') <p class="form-hint" style="color:var(--red);">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('ui.phone_number') }}</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="{{ __('ui.phone_ph') }}" required>
                @error('phone') <p class="form-hint" style="color:var(--red);">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('ui.email_optional') }}</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="customer@email.com">
            </div>

            <div style="display:flex; gap:10px; margin-top:8px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">{{ __('ui.add_customer') }}</button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">{{ __('ui.cancel') }}</a>
            </div>
        </form>
    </div>
</div>

@endsection
