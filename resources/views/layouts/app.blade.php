@php use Mcamara\LaravelLocalization\Facades\LaravelLocalization; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('ui.app_name')) – {{ auth()->user()->business->name ?? __('ui.nav_dashboard') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700&family=Geist+Mono:wght@400;500&display=swap">
    <style>
        /* ── Design Tokens ────────────────────────────────────────────────── */
        :root {
            --bg:        #f6f5f3;
            --surface:   #ffffff;
            --surface2:  #f0ede8;
            --border:    #e5e0d8;
            --border2:   #d0c9be;
            --text:      #1a1714;
            --text2:     #6b6560;
            --text3:     #9e9890;
            --accent:    #2d6a4f;
            --accent-lt: #d8f3dc;
            --accent2:   #f4a261;
            --accent2-lt:#fff3e6;
            --red:       #e63946;
            --red-lt:    #fde8ea;
            --amber:     #f4a261;
            --amber-lt:  #fff3e6;
            --violet:    #7c3aed;
            --violet-lt: #ede9fe;
            --rose:      #e11d48;
            --rose-lt:   #ffe4e6;
            --radius:    16px;
            --radius-sm: 10px;
            --shadow:    0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
            --shadow-lg: 0 8px 32px rgba(0,0,0,.10);
            --font:      'Geist', -apple-system, sans-serif;
            --mono:      'Geist Mono', monospace;
            --sidebar-w: 256px;
        }

        /* ── Reset ────────────────────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: 16px; -webkit-font-smoothing: antialiased; }
        body { font-family: var(--font); background: var(--bg); color: var(--text); line-height: 1.6; min-height: 100vh; display: flex; }

        /* ── Sidebar ──────────────────────────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            transition: transform .25s ease;
        }
        .sidebar-logo {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
        }
        .logo-mark {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none; color: var(--text);
        }
        .logo-icon {
            width: 36px; height: 36px;
            background: var(--accent);
            border-radius: 10px;
            display: grid; place-items: center;
            font-size: 18px;
        }
        .logo-text {
            font-size: 15px; font-weight: 600; letter-spacing: -.3px;
        }
        .logo-sub { font-size: 11px; color: var(--text3); margin-top: 1px; }

        .sidebar-biz {
            margin: 12px 12px 0;
            padding: 10px 12px;
            background: var(--bg);
            border-radius: var(--radius-sm);
        }
        .biz-name { font-size: 13px; font-weight: 600; }
        .biz-cat  { font-size: 11px; color: var(--text3); margin-top: 1px; }

        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-section { margin-bottom: 24px; }
        .nav-label { font-size: 10px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--text3); padding: 0 8px; margin-bottom: 4px; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: var(--radius-sm);
            text-decoration: none; color: var(--text2);
            font-size: 14px; font-weight: 500;
            transition: all .15s;
            position: relative;
        }
        .nav-item:hover { background: var(--bg); color: var(--text); }
        .nav-item.active { background: var(--accent-lt); color: var(--accent); }
        .nav-item .icon { width: 18px; text-align: center; font-size: 16px; }
        .nav-badge {
            margin-left: auto;
            background: var(--accent); color: white;
            font-size: 10px; font-weight: 600;
            padding: 2px 7px; border-radius: 20px;
        }

        .sidebar-footer {
            padding: 12px; border-top: 1px solid var(--border);
        }
        .sidebar-footer a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: var(--radius-sm);
            text-decoration: none; color: var(--text2); font-size: 13px; font-weight: 500;
            transition: all .15s;
        }
        .sidebar-footer a:hover { background: var(--bg); color: var(--red); }

        /* ── Main area ────────────────────────────────────────────────────── */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Topbar ───────────────────────────────────────────────────────── */
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title { font-size: 17px; font-weight: 600; letter-spacing: -.3px; }
        .topbar-actions { display: flex; align-items: center; gap: 10px; }

        .hamburger {
            display: none; background: none; border: none; cursor: pointer;
            padding: 6px; border-radius: 8px; color: var(--text);
        }
        .hamburger:hover { background: var(--bg); }

        /* ── Page content ─────────────────────────────────────────────────── */
        .page-content { padding: 28px; flex: 1; }
        .page-header { margin-bottom: 24px; display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .page-header-left h1 { font-size: 22px; font-weight: 700; letter-spacing: -.5px; }
        .page-header-left p { color: var(--text2); margin-top: 3px; font-size: 14px; }

        /* ── Buttons ──────────────────────────────────────────────────────── */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 18px; border-radius: var(--radius-sm);
            font-size: 14px; font-weight: 500; cursor: pointer;
            border: none; text-decoration: none; transition: all .15s;
            font-family: var(--font); white-space: nowrap;
        }
        .btn-primary { background: var(--accent); color: white; }
        .btn-primary:hover { background: #235c41; }
        .btn-secondary { background: var(--surface); color: var(--text); border: 1px solid var(--border2); }
        .btn-secondary:hover { background: var(--bg); }
        .btn-danger { background: var(--red-lt); color: var(--red); }
        .btn-danger:hover { background: var(--red); color: white; }
        .btn-sm { padding: 6px 14px; font-size: 13px; }
        .btn-xs { padding: 4px 10px; font-size: 12px; border-radius: 8px; }
        .btn-ghost { background: transparent; color: var(--text2); }
        .btn-ghost:hover { background: var(--bg); color: var(--text); }

        /* ── Cards ────────────────────────────────────────────────────────── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
        }
        .card-title { font-size: 14px; font-weight: 600; margin-bottom: 4px; }
        .card-sub { font-size: 13px; color: var(--text2); }

        /* ── Stat cards ───────────────────────────────────────────────────── */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 14px; margin-bottom: 24px; }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px 20px;
            box-shadow: var(--shadow);
        }
        .stat-icon { font-size: 20px; margin-bottom: 10px; }
        .stat-value { font-size: 28px; font-weight: 700; letter-spacing: -1px; line-height: 1; }
        .stat-label { font-size: 12px; color: var(--text2); margin-top: 5px; font-weight: 500; }
        .stat-delta { font-size: 11px; color: var(--accent); margin-top: 4px; }

        /* ── Alerts ───────────────────────────────────────────────────────── */
        .alert { padding: 12px 16px; border-radius: var(--radius-sm); font-size: 14px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .alert-success { background: var(--accent-lt); color: var(--accent); border: 1px solid #b7e4c7; }
        .alert-error   { background: var(--red-lt); color: var(--red); border: 1px solid #f5c2c7; }

        /* ── Badges ───────────────────────────────────────────────────────── */
        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-emerald  { background: var(--accent-lt); color: var(--accent); }
        .badge-amber    { background: var(--amber-lt); color: #92400e; }
        .badge-gray     { background: var(--surface2); color: var(--text2); }
        .badge-violet   { background: var(--violet-lt); color: var(--violet); }
        .badge-rose     { background: var(--rose-lt); color: var(--rose); }

        /* ── Tables ───────────────────────────────────────────────────────── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; font-size: 11px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--text3); padding: 10px 14px; border-bottom: 1px solid var(--border); white-space: nowrap; }
        td { padding: 13px 14px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: var(--bg); }

        /* ── Forms ────────────────────────────────────────────────────────── */
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: var(--text); }
        .form-hint { font-size: 12px; color: var(--text3); margin-top: 4px; }
        .form-control {
            width: 100%; padding: 10px 14px;
            border: 1px solid var(--border2); border-radius: var(--radius-sm);
            font-family: var(--font); font-size: 14px; color: var(--text);
            background: var(--surface); outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(45,106,79,.12); }
        select.form-control { appearance: none; cursor: pointer; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        /* ── Modal ────────────────────────────────────────────────────────── */
        .modal-backdrop {
            position: fixed; inset: 0; background: rgba(0,0,0,.4);
            backdrop-filter: blur(4px); z-index: 200;
            display: none; align-items: center; justify-content: center;
            padding: 20px;
        }
        .modal-backdrop.open { display: flex; }
        .modal {
            background: var(--surface);
            border-radius: var(--radius);
            width: 100%; max-width: 480px;
            box-shadow: var(--shadow-lg);
            animation: modal-in .2s ease;
        }
        @keyframes modal-in { from { transform: translateY(16px); opacity: 0; } to { transform: none; opacity: 1; } }
        .modal-header { padding: 20px 24px 0; display: flex; align-items: center; justify-content: space-between; }
        .modal-header h3 { font-size: 16px; font-weight: 600; }
        .modal-body { padding: 16px 24px; }
        .modal-footer { padding: 0 24px 20px; display: flex; gap: 10px; justify-content: flex-end; }
        .modal-close { background: none; border: none; font-size: 18px; cursor: pointer; color: var(--text2); padding: 4px; border-radius: 6px; }
        .modal-close:hover { color: var(--text); background: var(--bg); }

        /* ── Mobile overlay ───────────────────────────────────────────────── */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 99; }

        /* ── RTL Support ──────────────────────────────────────────────────── */
        [dir="rtl"] .sidebar { left: auto; right: 0; border-right: none; border-left: 1px solid var(--border); }
        [dir="rtl"] .main { margin-left: 0; margin-right: var(--sidebar-w); }
        [dir="rtl"] .nav-item { flex-direction: row-reverse; justify-content: flex-end; }
        [dir="rtl"] .nav-badge { margin-left: 0; margin-right: auto; }
        [dir="rtl"] .sidebar-footer a { flex-direction: row-reverse; }
        [dir="rtl"] .page-header { flex-direction: row-reverse; }
        [dir="rtl"] .page-header-left { text-align: right; }
        [dir="rtl"] .topbar-actions { flex-direction: row-reverse; }
        [dir="rtl"] th { text-align: right; }
        [dir="rtl"] body { font-family: 'Geist', 'Segoe UI', Tahoma, 'Noto Kufi Arabic', Arial, sans-serif; }

        /* ── Language switcher ─────────────────────────────────────────────── */
        .lang-switcher { display: flex; gap: 4px; align-items: center; }
        .lang-btn {
            padding: 3px 9px; border-radius: 6px; font-size: 12px; font-weight: 600;
            text-decoration: none; color: var(--text2); background: var(--bg);
            border: 1px solid var(--border2); transition: all .15s;
        }
        .lang-btn.active { background: var(--accent); color: white; border-color: var(--accent); }
        .lang-btn:hover:not(.active) { background: var(--accent-lt); color: var(--accent); border-color: var(--accent); }

        /* ── Responsive ───────────────────────────────────────────────────── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            [dir="rtl"] .sidebar { transform: translateX(100%); }
            .sidebar.open { transform: none; }
            .sidebar-overlay { display: none; }
            .sidebar-overlay.open { display: block; }
            .main { margin-left: 0; }
            [dir="rtl"] .main { margin-right: 0; }
            .hamburger { display: flex; }
            .page-content { padding: 16px; }
            .topbar { padding: 0 16px; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .form-row { grid-template-columns: 1fr; }
        }

        /* ── Utils ────────────────────────────────────────────────────────── */
        .text-muted { color: var(--text2); }
        .text-sm { font-size: 13px; }
        .text-xs { font-size: 12px; }
        .fw-600 { font-weight: 600; }
        .mt-4 { margin-top: 4px; }
        .mt-8 { margin-top: 8px; }
        .mt-16 { margin-top: 16px; }
        .mt-24 { margin-top: 24px; }
        .mb-16 { margin-bottom: 16px; }
        .mb-24 { margin-bottom: 24px; }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-8 { gap: 8px; }
        .gap-12 { gap: 12px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }

        /* ── Page transitions ─────────────────────────────────────────────── */
        .page-content { animation: fade-up .2s ease; }
        @keyframes fade-up { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    </style>
    @stack('styles')
</head>
<body>

{{-- Sidebar Overlay --}}
<div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()"></div>

{{-- Sidebar --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <a href="{{ route('dashboard') }}" class="logo-mark">
            <div class="logo-icon">🌱</div>
            <div>
                <div class="logo-text">{{ __('ui.app_name') }}</div>
                <div class="logo-sub">{{ __('ui.loyalty_platform') }}</div>
            </div>
        </a>
    </div>

    @if(auth()->user()->business)
    <div class="sidebar-biz">
        <div class="biz-name">{{ auth()->user()->business->category_emoji }} {{ auth()->user()->business->name }}</div>
        <div class="biz-cat">{{ auth()->user()->business->category_label }}</div>
    </div>
    @endif

    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-label">{{ __('ui.nav_overview') }}</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="icon">⬛</span> {{ __('ui.nav_dashboard') }}
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-label">{{ __('ui.nav_loyalty') }}</div>
            <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <span class="icon">👥</span> {{ __('ui.nav_customers') }}
            </a>
            <a href="{{ route('rewards.index') }}" class="nav-item {{ request()->routeIs('rewards.*') ? 'active' : '' }}">
                <span class="icon">🎁</span> {{ __('ui.nav_rewards') }}
            </a>
            <a href="{{ route('qr.index') }}" class="nav-item {{ request()->routeIs('qr.*') ? 'active' : '' }}">
                <span class="icon">◻️</span> {{ __('ui.nav_qr_codes') }}
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-label">{{ __('ui.nav_growth') }}</div>
            <a href="{{ route('suggestions.index') }}" class="nav-item {{ request()->routeIs('suggestions.*') ? 'active' : '' }}">
                <span class="icon">✨</span> {{ __('ui.nav_suggestions') }}
                @if(auth()->user()->business)
                    @php $count = auth()->user()->business->aiSuggestions()->active()->count(); @endphp
                    @if($count > 0)
                        <span class="nav-badge">{{ $count }}</span>
                    @endif
                @endif
            </a>
            <a href="{{ route('growth.index') }}" class="nav-item {{ request()->routeIs('growth.*') ? 'active' : '' }}">
                <span class="icon">🎯</span> {{ __('ui.nav_growth_plan') }}
            </a>
            <a href="{{ route('campaigns.index') }}" class="nav-item {{ request()->routeIs('campaigns.*') ? 'active' : '' }}">
                <span class="icon">📣</span> {{ __('ui.nav_campaigns') }}
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-label">{{ __('ui.nav_marketing') }}</div>
            <a href="{{ route('content.index') }}" class="nav-item {{ request()->routeIs('content.*') ? 'active' : '' }}">
                <span class="icon">✍️</span> {{ __('ui.nav_content_studio') }}
            </a>
            <a href="{{ route('reels.index') }}" class="nav-item {{ request()->routeIs('reels.*') ? 'active' : '' }}">
                <span class="icon">🎬</span> {{ __('ui.nav_reel_ideas') }}
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <a href="{{ route('business.settings') }}">{{ __('ui.nav_settings') }}</a>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            🚪 &nbsp;{{ __('ui.sign_out') }}
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
    </div>
</aside>

{{-- Main --}}
<div class="main">
    <header class="topbar">
        <div style="display:flex; align-items:center; gap:12px;">
            <button class="hamburger" onclick="toggleSidebar()">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                    <rect y="3" width="20" height="2" rx="1"/>
                    <rect y="9" width="20" height="2" rx="1"/>
                    <rect y="15" width="20" height="2" rx="1"/>
                </svg>
            </button>
            <span class="topbar-title">@yield('title', 'Dashboard')</span>
        </div>
        <div class="topbar-actions">
            <div class="lang-switcher">
                @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    <a href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}"
                       class="lang-btn {{ app()->getLocale() === $localeCode ? 'active' : '' }}"
                       hreflang="{{ $localeCode }}">
                        {{ strtoupper($localeCode) }}
                    </a>
                @endforeach
            </div>
            @if(auth()->user()->business)
            <a href="{{ route('checkin.scan', auth()->user()->business->mainQrCode->token ?? '') }}" target="_blank" class="btn btn-secondary btn-sm">
                {{ __('ui.topbar_my_qr') }}
            </a>
            @endif
            <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm">
                {{ __('ui.topbar_add_customer') }}
            </a>
        </div>
    </header>

    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">⚠️ {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebar-overlay').classList.toggle('open');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebar-overlay').classList.remove('open');
}
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('[data-modal]').forEach(el => {
    el.addEventListener('click', () => openModal(el.dataset.modal));
});
</script>
@stack('scripts')
</body>
</html>
