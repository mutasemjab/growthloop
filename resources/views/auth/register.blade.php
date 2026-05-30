<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.register_title') }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&display=swap">
    <style>
        :root { --accent: #2d6a4f; --accent-lt: #d8f3dc; --border: #e5e0d8; --bg: #f6f5f3; --text: #1a1714; --text2: #6b6560; --red: #e63946; --radius: 16px; --radius-sm: 10px; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Geist', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px; }
        [dir="rtl"] body { font-family: 'Geist', 'Segoe UI', Tahoma, Arial, sans-serif; }
        .wrap { width: 100%; max-width: 440px; }
        .logo { text-align: center; margin-bottom: 28px; }
        .logo-icon { width: 48px; height: 48px; background: var(--accent); border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 10px; }
        .logo h1 { font-size: 22px; font-weight: 700; }
        .logo p { color: var(--text2); font-size: 14px; margin-top: 4px; }
        .card { background: white; border-radius: var(--radius); padding: 28px; border: 1px solid var(--border); }
        .form-group { margin-bottom: 14px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; }
        .form-control { width: 100%; padding: 11px 14px; border: 1.5px solid var(--border); border-radius: var(--radius-sm); font-family: inherit; font-size: 15px; outline: none; transition: all .15s; }
        .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(45,106,79,.12); }
        .form-hint { font-size: 12px; color: var(--red); margin-top: 4px; }
        .btn-submit { width: 100%; padding: 12px; background: var(--accent); color: white; border: none; border-radius: var(--radius-sm); font-size: 15px; font-weight: 600; cursor: pointer; font-family: inherit; margin-top: 8px; transition: background .15s; }
        .btn-submit:hover { background: #235c41; }
        .form-switch { text-align: center; font-size: 14px; color: var(--text2); margin-top: 18px; }
        .form-switch a { color: var(--accent); font-weight: 500; }
        .alert { padding: 10px 14px; background: #fde8ea; color: var(--red); border-radius: var(--radius-sm); font-size: 13px; margin-bottom: 16px; }
        .lang-switcher { text-align: center; margin-bottom: 16px; display: flex; gap: 6px; justify-content: center; }
        .lang-btn { padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; color: var(--text2); background: white; border: 1px solid var(--border); }
        .lang-btn.active { background: var(--accent); color: white; border-color: var(--accent); }
    </style>
</head>
<body>
@php use Mcamara\LaravelLocalization\Facades\LaravelLocalization; @endphp
<div class="wrap">
    <div class="lang-switcher">
        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
            <a href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}"
               class="lang-btn {{ app()->getLocale() === $localeCode ? 'active' : '' }}">
                {{ strtoupper($localeCode) }}
            </a>
        @endforeach
    </div>
    <div class="logo">
        <div class="logo-icon">🌱</div>
        <h1>{{ __('ui.create_account') }}</h1>
        <p>{{ __('ui.register_free') }}</p>
    </div>

    <div class="card">
        @if ($errors->any())
        <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('ui.your_name') }}</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="{{ __('ui.your_name') }}">
                @error('name') <p class="form-hint">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('ui.email_address') }}</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="you@business.com">
                @error('email') <p class="form-hint">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('ui.password') }}</label>
                <input type="password" name="password" class="form-control" required placeholder="{{ __('ui.min_8_chars') }}">
                @error('password') <p class="form-hint">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('ui.confirm_password') }}</label>
                <input type="password" name="password_confirmation" class="form-control" required placeholder="{{ __('ui.repeat_password') }}">
            </div>
            <button type="submit" class="btn-submit">{{ __('ui.create_account_btn') }}</button>
        </form>
    </div>

    <div class="form-switch" style="margin-top:16px;">
        {{ __('ui.have_account') }} <a href="{{ route('login') }}">→</a>
    </div>
</div>
</body>
</html>
