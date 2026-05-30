<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.setup_title') }} – {{ __('ui.app_name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=geist:400,500,600,700&display=swap" rel="stylesheet">
    <style>
        [dir="rtl"] body { font-family: 'Geist', 'Segoe UI', Tahoma, Arial, sans-serif; }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --accent:    #2d6a4f;
            --accent-lt: #d8f3dc;
            --border:    #e2e8f0;
            --bg:        #f6f5f3;
            --text:      #0f172a;
            --text2:     #64748b;
            --red:       #e63946;
            --radius:    14px;
            --radius-sm: 10px;
        }

        body {
            font-family: 'Geist', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .wrap { width: 100%; max-width: 520px; }

        /* Logo */
        .logo { text-align: center; margin-bottom: 28px; }
        .logo-icon {
            width: 52px; height: 52px;
            background: var(--accent); border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 26px; margin-bottom: 12px;
        }
        .logo h1 { font-size: 22px; font-weight: 700; }
        .logo p   { color: var(--text2); font-size: 14px; margin-top: 4px; }

        /* Card */
        .card {
            background: white;
            border-radius: var(--radius);
            padding: 28px;
            border: 1px solid var(--border);
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        /* Category grid */
        .section-label {
            font-size: 13px; font-weight: 600;
            margin-bottom: 10px; color: var(--text);
        }
        .cat-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }
        .cat-item { position: relative; }

        /* Hide the radio visually but keep it in the flow for :checked to work */
        .cat-input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
            pointer-events: none;
        }

        .cat-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 16px 12px;
            border: 2px solid var(--border);
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all .15s;
            background: white;
            user-select: none;
        }
        .cat-label:hover {
            border-color: var(--accent);
            background: #f0fdf4;
        }
        .cat-input:checked ~ .cat-label {
            border-color: var(--accent);
            background: var(--accent-lt);
            box-shadow: 0 0 0 3px rgba(45,106,79,.12);
        }
        .cat-emoji { font-size: 30px; line-height: 1; }
        .cat-name  { font-size: 13px; font-weight: 600; color: var(--text); }

        /* Form */
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; }
        .form-control {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-family: inherit; font-size: 14px;
            outline: none; background: white;
            transition: all .15s; color: var(--text);
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(45,106,79,.12);
        }
        .form-hint { font-size: 12px; color: var(--text2); margin-top: 4px; }
        .form-hint.error { color: var(--red); }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        @media(max-width: 480px) { .form-row { grid-template-columns: 1fr; } .cat-grid { grid-template-columns: 1fr 1fr; } }

        /* Submit */
        .btn-submit {
            width: 100%; padding: 13px;
            background: var(--accent); color: white;
            border: none; border-radius: var(--radius-sm);
            font-size: 15px; font-weight: 700;
            cursor: pointer; font-family: inherit;
            margin-top: 8px; transition: background .15s;
            letter-spacing: -.2px;
        }
        .btn-submit:hover { background: #235c41; }

        /* Error banner */
        .alert-error {
            background: #fde8ea; color: var(--red);
            border-radius: var(--radius-sm);
            padding: 10px 14px; font-size: 13px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
<div class="wrap">

    <div class="logo">
        <div class="logo-icon">🌱</div>
        <h1>{{ __('ui.setup_title') }}</h1>
        <p>{{ __('ui.setup_subtitle') }}</p>
    </div>

    <div class="card">

        @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('business.store') }}" method="POST">
            @csrf

            {{-- Business type --}}
            <div class="section-label">{{ __('ui.business_type') }}</div>
            <div class="cat-grid">
                @foreach(['cafe' => ['☕', __('ui.cat_cafe')], 'restaurant' => ['🍽️', __('ui.cat_restaurant')], 'salon' => ['💅', __('ui.cat_salon')], 'gym' => ['💪', __('ui.cat_gym')]] as $val => $info)
                <div class="cat-item">
                    <input
                        type="radio"
                        name="category"
                        id="cat-{{ $val }}"
                        value="{{ $val }}"
                        class="cat-input"
                        {{ old('category', 'cafe') === $val ? 'checked' : '' }}
                    >
                    <label for="cat-{{ $val }}" class="cat-label">
                        <span class="cat-emoji">{{ $info[0] }}</span>
                        <span class="cat-name">{{ $info[1] }}</span>
                    </label>
                </div>
                @endforeach
            </div>

            {{-- Business name --}}
            <div class="form-group">
                <label class="form-label" for="name">{{ __('ui.business_name') }} <span style="color:var(--red)">*</span></label>
                <input
                    type="text" id="name" name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="{{ __('ui.business_name_placeholder') }}"
                    required autofocus
                >
                @error('name')
                <p class="form-hint error">{{ $message }}</p>
                @enderror
            </div>

            {{-- City + Phone --}}
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="city">{{ __('ui.city') }}</label>
                    <input type="text" id="city" name="city" class="form-control"
                           value="{{ old('city') }}" placeholder="Amman">
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone">{{ __('ui.phone') }}</label>
                    <input type="text" id="phone" name="phone" class="form-control"
                           value="{{ old('phone') }}" placeholder="+962 6...">
                </div>
            </div>

            {{-- Points settings --}}
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="points_per_purchase">{{ __('ui.points_per_visit') }}</label>
                    <input type="number" id="points_per_purchase" name="points_per_purchase"
                           class="form-control"
                           value="{{ old('points_per_purchase', 10) }}" min="1" max="100">
                    <p class="form-hint">{{ __('ui.points_awarded_hint') }}</p>
                </div>
                <div class="form-group">
                    <label class="form-label" for="points_to_reward">{{ __('ui.points_to_reward') }}</label>
                    <input type="number" id="points_to_reward" name="points_to_reward"
                           class="form-control"
                           value="{{ old('points_to_reward', 100) }}" min="10">
                    <p class="form-hint">{{ __('ui.points_needed_hint') }}</p>
                </div>
            </div>

            <button type="submit" class="btn-submit">{{ __('ui.launch_btn') }}</button>
        </form>
    </div>

</div>
</body>
</html>
