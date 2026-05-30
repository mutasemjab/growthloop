@php use Mcamara\LaravelLocalization\Facades\LaravelLocalization; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('ui.admin_overview')) — {{ __('ui.admin_panel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=geist:400,500,600,700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-bg:    #0f172a;
            --sidebar-text:  #94a3b8;
            --sidebar-hover: #1e293b;
            --sidebar-active:#1e293b;
            --accent:        #10b981;
            --accent-dark:   #059669;
            --main-bg:       #f1f5f9;
            --card-bg:       #ffffff;
            --border:        #e2e8f0;
            --text:          #0f172a;
            --text-muted:    #64748b;
            --shadow:        0 1px 3px rgba(0,0,0,.08);
            --radius:        10px;
        }

        body { font-family: 'Geist', system-ui, sans-serif; background: var(--main-bg); color: var(--text); }

        /* ── Layout ── */
        .admin-wrap { display: flex; min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            width: 240px; min-height: 100vh; background: var(--sidebar-bg);
            display: flex; flex-direction: column; position: fixed; top: 0; left: 0; z-index: 50;
        }
        .sidebar-logo {
            padding: 22px 20px; color: #fff; font-size: 15px; font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,.08); display: flex; align-items: center; gap: 10px;
        }
        .sidebar-logo-icon { font-size: 20px; }
        .sidebar-nav { flex: 1; padding: 12px 0; }
        .sidebar-section { padding: 16px 20px 6px; font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.8px; color: #475569; }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 10px; padding: 10px 20px;
            color: var(--sidebar-text); text-decoration: none; font-size: 14px;
            transition: all 0.15s; border-left: 3px solid transparent;
        }
        .sidebar-nav a:hover { background: var(--sidebar-hover); color: #e2e8f0; }
        .sidebar-nav a.active {
            background: var(--sidebar-active); color: #fff;
            border-left-color: var(--accent);
        }
        .sidebar-nav a .nav-icon { font-size: 16px; width: 20px; text-align: center; }
        .sidebar-footer {
            padding: 16px 20px; border-top: 1px solid rgba(255,255,255,.08);
            color: #64748b; font-size: 12px;
        }
        .sidebar-footer p { margin-bottom: 10px; word-break: break-all; }
        .sidebar-footer form button {
            background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1);
            color: #94a3b8; padding: 6px 14px; border-radius: 6px; font-size: 12px;
            cursor: pointer; width: 100%; transition: all 0.15s;
        }
        .sidebar-footer form button:hover { background: rgba(255,255,255,.12); color: #fff; }

        /* ── Main ── */
        .main { margin-left: 240px; flex: 1; display: flex; flex-direction: column; }
        .topbar {
            background: var(--card-bg); border-bottom: 1px solid var(--border);
            padding: 0 32px; height: 60px; display: flex; align-items: center;
            justify-content: space-between; position: sticky; top: 0; z-index: 40;
        }
        .topbar-title { font-size: 16px; font-weight: 600; color: var(--text); }
        .topbar-breadcrumb { font-size: 13px; color: var(--text-muted); }
        .topbar-actions { display: flex; align-items: center; gap: 12px; }
        .admin-tag {
            background: #dbeafe; color: #1e40af; font-size: 11px; font-weight: 600;
            padding: 3px 10px; border-radius: 100px; letter-spacing: 0.5px;
        }
        .content { padding: 28px 32px; flex: 1; }

        /* ── Alerts ── */
        .alert {
            padding: 12px 16px; border-radius: var(--radius); font-size: 14px;
            margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
        }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-info    { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }

        /* ── Cards ── */
        .card {
            background: var(--card-bg); border: 1px solid var(--border);
            border-radius: var(--radius); margin-bottom: 24px;
        }
        .card-header {
            padding: 16px 24px; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-header h3 { font-size: 15px; font-weight: 600; }
        .card-body { padding: 24px; }

        /* ── Stats grid ── */
        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 16px; margin-bottom: 24px;
        }
        .stat-card {
            background: var(--card-bg); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 20px;
        }
        .stat-icon { font-size: 26px; margin-bottom: 10px; }
        .stat-val  { font-size: 30px; font-weight: 700; color: var(--text); line-height: 1; }
        .stat-lbl  { font-size: 13px; color: var(--text-muted); margin-top: 6px; }
        .stat-sub  { font-size: 12px; color: var(--accent); margin-top: 4px; font-weight: 500; }

        /* ── Table ── */
        .tbl-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th {
            padding: 11px 20px; text-align: left; font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted);
            background: #f8fafc; border-bottom: 1px solid var(--border);
        }
        td {
            padding: 13px 20px; font-size: 13px; border-bottom: 1px solid var(--border);
            vertical-align: middle; color: var(--text);
        }
        tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #fafafa; }

        /* ── Badges ── */
        .badge {
            display: inline-flex; align-items: center; padding: 3px 10px;
            border-radius: 100px; font-size: 11px; font-weight: 600;
        }
        .badge-green  { background: #d1fae5; color: #065f46; }
        .badge-red    { background: #fee2e2; color: #991b1b; }
        .badge-blue   { background: #dbeafe; color: #1e40af; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-violet { background: #ede9fe; color: #5b21b6; }
        .badge-gray   { background: #f1f5f9; color: #475569; }

        /* ── Buttons ── */
        .btn {
            display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px;
            border-radius: 8px; font-size: 13px; font-weight: 500; cursor: pointer;
            border: none; text-decoration: none; transition: all 0.15s; line-height: 1;
        }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: var(--accent-dark); }
        .btn-outline { background: transparent; color: var(--text-muted); border: 1px solid var(--border); }
        .btn-outline:hover { background: var(--main-bg); }
        .btn-danger  { background: #fee2e2; color: #dc2626; }
        .btn-danger:hover { background: #fecaca; }
        .btn-sm { padding: 5px 12px; font-size: 12px; }

        /* ── Pagination ── */
        .pagination { display: flex; gap: 4px; margin-top: 20px; justify-content: center; }
        .pagination .page-link {
            padding: 6px 12px; border: 1px solid var(--border); border-radius: 6px;
            font-size: 13px; color: var(--text-muted); text-decoration: none; background: white;
        }
        .pagination .page-link:hover { background: var(--main-bg); }
        .pagination .active .page-link { background: var(--accent); color: white; border-color: var(--accent); }

        /* ── RTL Support ── */
        [dir="rtl"] .sidebar { left: auto; right: 0; }
        [dir="rtl"] .main { margin-left: 0; margin-right: 240px; }
        [dir="rtl"] .sidebar-nav a { border-left: none; border-right: 3px solid transparent; }
        [dir="rtl"] .sidebar-nav a.active { border-right-color: var(--accent); border-left-color: transparent; }
        [dir="rtl"] th { text-align: right; }
        [dir="rtl"] body { font-family: 'Geist', 'Segoe UI', Tahoma, Arial, sans-serif; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.25s; }
            [dir="rtl"] .sidebar { transform: translateX(100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            [dir="rtl"] .main { margin-right: 0; }
            .content { padding: 16px; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="admin-wrap">
    {{-- Sidebar --}}
    <aside class="sidebar">
        <div class="sidebar-logo">
            <span class="sidebar-logo-icon">🚀</span>
            {{ __('ui.admin_panel') }}
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section">{{ __('ui.admin_platform') }}</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">📊</span> {{ __('ui.admin_overview') }}
            </a>
            <a href="{{ route('admin.businesses.index') }}" class="{{ request()->routeIs('admin.businesses.*') ? 'active' : '' }}">
                <span class="nav-icon">🏢</span> {{ __('ui.admin_businesses') }}
            </a>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <span class="nav-icon">👥</span> {{ __('ui.admin_users') }}
            </a>
            <a href="{{ route('admin.suggestions.index') }}" class="{{ request()->routeIs('admin.suggestions.*') ? 'active' : '' }}">
                <span class="nav-icon">💡</span> {{ __('ui.admin_ai_suggestions') }}
            </a>

            <div class="sidebar-section">{{ __('ui.admin_switch') }}</div>
            <a href="{{ route('dashboard') }}">
                <span class="nav-icon">🏪</span> {{ __('ui.admin_merchant_view') }}
            </a>
        </nav>

        <div class="sidebar-footer">
            <p>{{ auth()->user()->email }}</p>
            <div style="display:flex;gap:4px;margin-bottom:10px;">
                @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    <a href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}"
                       style="padding:3px 8px;border-radius:4px;font-size:11px;font-weight:600;text-decoration:none;
                              background:{{ app()->getLocale()===$localeCode ? 'var(--accent)' : 'rgba(255,255,255,.08)' }};
                              color:{{ app()->getLocale()===$localeCode ? 'white' : '#94a3b8' }}">
                        {{ strtoupper($localeCode) }}
                    </a>
                @endforeach
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">{{ __('ui.admin_sign_out') }}</button>
            </form>
        </div>
    </aside>

    {{-- Main content --}}
    <div class="main">
        <div class="topbar">
            <div>
                <div class="topbar-title">@yield('title', 'Admin')</div>
                <div class="topbar-breadcrumb">@yield('breadcrumb', 'GrowthLoop Admin')</div>
            </div>
            <div class="topbar-actions">
                <span class="admin-tag">ADMIN</span>
                <span style="font-size:13px;color:var(--text-muted);">{{ auth()->user()->name }}</span>
            </div>
        </div>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">⚠️ {{ session('error') }}</div>
            @endif
            @if(session('info'))
                <div class="alert alert-info">ℹ️ {{ session('info') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>
