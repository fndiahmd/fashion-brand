<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — @yield('title', 'NOIRVÉ')</title>
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('bootstrap-icons/font/bootstrap-icons.css') }}" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@200;300;400;500&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --nv-black: #0a0a0a;
            --nv-white: #fafafa;
            --nv-gray: #6b6b6b;
            --nv-light: #f4f3f0;
            --nv-border: #e2e0db;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Jost', sans-serif;
            font-weight: 300;
            background: var(--nv-light);
            color: var(--nv-black);
            margin: 0;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .admin-sidebar {
            width: 220px;
            min-height: 100vh;
            background: var(--nv-black);
            color: var(--nv-white);
            padding: 0;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
        }

        .admin-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            padding: 28px 24px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .admin-brand em {
            font-weight: 300;
            font-style: italic;
        }

        .admin-brand small {
            display: block;
            font-family: 'Jost', sans-serif;
            font-size: 0.55rem;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            opacity: 0.4;
            margin-top: 4px;
            font-weight: 400;
        }

        .admin-nav {
            padding: 16px 0;
            flex: 1;
        }

        .admin-nav a {
            display: block;
            padding: 11px 24px;
            font-size: 0.68rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5);
            transition: all 0.2s;
        }

        .admin-nav a:hover,
        .admin-nav a.active {
            color: var(--nv-white);
            background: rgba(255, 255, 255, 0.08);
        }

        .admin-nav .nav-section {
            font-size: 0.55rem;
            letter-spacing: 0.26em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.2);
            padding: 20px 24px 8px;
        }

        .admin-main {
            margin-left: 220px;
            min-height: 100vh;
        }

        .admin-topbar {
            background: var(--nv-white);
            border-bottom: 1px solid var(--nv-border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-title {
            font-size: 1.1rem;
            font-weight: 500;
        }

        .admin-user {
            font-size: 0.72rem;
            color: var(--nv-gray);
            letter-spacing: 0.1em;
        }

        .admin-content {
            padding: 32px;
        }

        .nv-stat-card {
            background: var(--nv-white);
            border: 1px solid var(--nv-border);
            padding: 1.4rem 1.5rem;
        }

        .nv-stat-label {
            font-size: 0.6rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--nv-gray);
            margin-bottom: 10px;
        }

        .nv-stat-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 300;
        }

        .nv-stat-change {
            font-size: 0.72rem;
            color: var(--nv-gray);
            margin-top: 6px;
        }

        .nv-stat-change.up {
            color: #1D9E75;
        }

        /* TABLE */
        .nv-admin-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.83rem;
            background: var(--nv-white);
        }

        .nv-admin-table th {
            font-size: 0.6rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--nv-gray);
            padding: 12px 16px;
            border-bottom: 1px solid var(--nv-border);
            font-weight: 400;
            text-align: left;
        }

        .nv-admin-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--nv-border);
            vertical-align: middle;
        }

        .nv-admin-table tr:last-child td {
            border-bottom: none;
        }

        .nv-admin-table tr:hover td {
            background: #faf9f7;
        }

        /* STATUS PILLS */
        .nv-status {
            display: inline-block;
            padding: 4px 12px;
            font-size: 0.6rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            border-radius: 2px;
        }

        .nv-status-pending {
            background: #faeeda;
            color: #633806;
        }

        .nv-status-processing {
            background: #e6f1fb;
            color: #0c447c;
        }

        .nv-status-shipped {
            background: #e1f5ee;
            color: #085041;
        }

        .nv-status-completed {
            background: #eaf3de;
            color: #27500a;
        }

        .nv-status-cancelled {
            background: #fcebeb;
            color: #501313;
        }

        .btn-nv {
            background: var(--nv-black);
            color: var(--nv-white);
            border: 1px solid var(--nv-black);
            padding: 10px 24px;
            font-family: 'Jost', sans-serif;
            font-size: 0.68rem;
            font-weight: 400;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            border-radius: 0;
            cursor: pointer;
            display: inline-block;
        }

        .btn-nv:hover {
            background: transparent;
            color: var(--nv-black);
        }

        .btn-nv-sm {
            padding: 6px 14px;
            font-size: 0.62rem;
        }

        .btn-nv-outline {
            background: transparent;
            color: var(--nv-black);
            border: 1px solid var(--nv-border);
            padding: 9px 24px;
            font-family: 'Jost', sans-serif;
            font-size: 0.68rem;
            font-weight: 400;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            border-radius: 0;
            cursor: pointer;
            display: inline-block;
        }

        .btn-nv-outline:hover {
            border-color: var(--nv-black);
            color: var(--nv-black);
        }

        .btn-nv-danger {
            background: #8b2020;
            color: var(--nv-white);
            border: 1px solid #8b2020;
        }

        .btn-nv-danger:hover {
            background: transparent;
            color: #8b2020;
        }

        .nv-form-label {
            font-size: 0.62rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            margin-bottom: 8px;
            color: var(--nv-gray);
            display: block;
        }

        .nv-form-control {
            border: 1px solid var(--nv-border);
            border-radius: 0;
            padding: 11px 14px;
            font-family: 'Jost', sans-serif;
            font-size: 0.85rem;
            font-weight: 300;
            background: transparent;
            width: 100%;
        }

        .nv-form-control:focus {
            border-color: var(--nv-black);
            box-shadow: none;
            outline: none;
        }

        .nv-select {
            border: 1px solid var(--nv-border);
            border-radius: 0;
            padding: 11px 14px;
            font-family: 'Jost', sans-serif;
            font-size: 0.85rem;
            font-weight: 300;
            background: transparent;
            width: 100%;
        }

        .nv-card {
            background: var(--nv-white);
            border: 1px solid var(--nv-border);
            padding: 2rem;
        }

        /* ALERTS */
        .nv-alert {
            padding: 12px 18px;
            font-size: 0.8rem;
            border-left: 3px solid var(--nv-black);
            background: var(--nv-light);
            margin-bottom: 20px;
        }

        .nv-alert-success {
            border-color: #1D9E75;
            background: #e1f5ee;
            color: #085041;
        }

        .nv-alert-error {
            border-color: #8b2020;
            background: #fcebeb;
            color: #501313;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="admin-sidebar">
        <div class="admin-brand">NOIR<em>VÉ</em><small>Admin Panel</small></div>
        <nav class="admin-nav">
            <div class="nav-section">Overview</div>
            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>
            <div class="nav-section">Catalog</div>
            <a href="{{ route('admin.products.index') }}"
                class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-bag me-2"></i> Products
            </a>
            <a href="{{ route('admin.categories.index') }}"
                class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags me-2"></i> Categories
            </a>
            <div class="nav-section">Sales</div>
            <a href="{{ route('admin.orders.index') }}"
                class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-receipt me-2"></i> Orders
            </a>
            <div class="nav-section" style="margin-top:auto"></div>
            <a href="{{ route('home') }}"><i class="bi bi-arrow-left me-2"></i> Storefront</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    style="background:none;border:none;font-family:'Jost',sans-serif;font-size:0.68rem;letter-spacing:0.18em;text-transform:uppercase;color:rgba(255,255,255,0.5);cursor:pointer;padding:11px 24px;width:100%;text-align:left;display:flex;align-items:center;gap:8px">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </nav>
    </div>
    <div class="admin-main">
        <div class="admin-topbar">
            <div class="admin-title">@yield('title', 'Dashboard')</div>
            <div class="admin-user">{{ auth()->user()->name }}</div>
        </div>
        <div class="admin-content">
            @if (session('success'))
                <div class="nv-alert nv-alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="nv-alert nv-alert-error">{{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
