<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NOIRVÉ') — Fashion Store</title>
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
            background: var(--nv-white);
            color: var(--nv-black);
            letter-spacing: 0.01em;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* NAVBAR */
        .nv-navbar {
            border-bottom: 1px solid var(--nv-border);
            padding: 0;
            background: var(--nv-white);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nv-navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .nv-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            font-weight: 600;
            letter-spacing: 0.22em;
            text-transform: uppercase;
        }

        .nv-brand em {
            font-style: italic;
            font-weight: 300;
        }

        .nv-nav-links a {
            font-size: 0.7rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--nv-gray);
            margin: 0 18px;
            transition: color 0.2s;
        }

        .nv-nav-links a:hover {
            color: var(--nv-black);
        }

        .nv-nav-icons a {
            font-size: 0.7rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--nv-gray);
            margin-left: 24px;
            transition: color 0.2s;
        }

        .nv-nav-icons a:hover {
            color: var(--nv-black);
        }

        .nv-cart-badge {
            background: var(--nv-black);
            color: var(--nv-white);
            border-radius: 50%;
            width: 16px;
            height: 16px;
            font-size: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 3px;
            vertical-align: middle;
        }

        /* MAIN CONTENT */
        .nv-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
        }

        .nv-section {
            padding: 60px 0;
        }

        /* BUTTONS */
        .btn-nv {
            background: var(--nv-black);
            color: var(--nv-white);
            border: 1px solid var(--nv-black);
            padding: 14px 36px;
            font-family: 'Jost', sans-serif;
            font-size: 0.7rem;
            font-weight: 400;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            border-radius: 0;
            transition: all 0.2s;
            cursor: pointer;
            display: inline-block;
        }

        .btn-nv:hover {
            background: transparent;
            color: var(--nv-black);
        }

        .btn-nv-outline {
            background: transparent;
            color: var(--nv-black);
            border: 1px solid var(--nv-border);
            padding: 13px 36px;
            font-family: 'Jost', sans-serif;
            font-size: 0.7rem;
            font-weight: 400;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            border-radius: 0;
            transition: all 0.2s;
            cursor: pointer;
            display: inline-block;
        }

        .btn-nv-outline:hover {
            border-color: var(--nv-black);
            color: var(--nv-black);
        }

        /* PRODUCT CARD */
        .nv-product-card {
            cursor: pointer;
        }

        .nv-product-img {
            background: var(--nv-light);
            aspect-ratio: 3/4;
            overflow: hidden;
            position: relative;
            margin-bottom: 16px;
        }

        .nv-product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .nv-product-img:hover img {
            transform: scale(1.04);
        }

        .nv-product-img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--nv-light);
        }

        .nv-product-img-placeholder i {
            font-size: 2.5rem;
            color: var(--nv-border);
        }

        .nv-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: var(--nv-black);
            color: var(--nv-white);
            font-size: 0.6rem;
            letter-spacing: 0.14em;
            padding: 5px 10px;
            text-transform: uppercase;
        }

        .nv-badge-sale {
            background: #8b2020;
        }

        .nv-product-category {
            font-size: 0.65rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--nv-gray);
            margin-bottom: 4px;
        }

        .nv-product-name {
            font-size: 0.9rem;
            font-weight: 400;
            margin-bottom: 6px;
        }

        .nv-product-price {
            font-size: 0.95rem;
        }

        .nv-price-old {
            font-size: 0.8rem;
            color: var(--nv-gray);
            text-decoration: line-through;
            margin-left: 8px;
        }

        /* STATUS PILLS */
        .nv-status {
            display: inline-block;
            padding: 4px 12px;
            font-size: 0.65rem;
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

        /* SECTION LABEL */
        .nv-label {
            font-size: 0.62rem;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: var(--nv-gray);
            margin-bottom: 8px;
        }

        .nv-heading {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            font-weight: 300;
            line-height: 1.15;
            margin-bottom: 0;
        }

        /* ALERTS */
        .nv-alert {
            padding: 14px 20px;
            font-size: 0.82rem;
            border-left: 3px solid var(--nv-black);
            background: var(--nv-light);
            border-radius: 0;
            margin-bottom: 24px;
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

        /* FORM ELEMENTS */
        .nv-form-label {
            font-size: 0.65rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            margin-bottom: 8px;
            color: var(--nv-gray);
        }

        .nv-form-control {
            border: 1px solid var(--nv-border);
            border-radius: 0;
            padding: 12px 16px;
            font-family: 'Jost', sans-serif;
            font-size: 0.88rem;
            font-weight: 300;
            background: transparent;
        }

        .nv-form-control:focus {
            border-color: var(--nv-black);
            box-shadow: none;
            outline: none;
        }

        .nv-select {
            border: 1px solid var(--nv-border);
            border-radius: 0;
            padding: 12px 16px;
            font-family: 'Jost', sans-serif;
            font-size: 0.88rem;
            font-weight: 300;
            background: transparent;
            appearance: none;
        }

        /* FOOTER */
        .nv-footer {
            border-top: 1px solid var(--nv-border);
            padding: 48px 40px 32px;
            margin-top: 80px;
        }

        .nv-footer-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            font-weight: 600;
            letter-spacing: 0.2em;
        }

        .nv-footer-copy {
            font-size: 0.68rem;
            color: var(--nv-gray);
            letter-spacing: 0.1em;
            margin-top: 32px;
        }

        /* DIVIDERS */
        .nv-divider {
            border: none;
            border-top: 1px solid var(--nv-border);
            margin: 32px 0;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .nv-navbar-inner {
                padding: 16px 20px;
            }

            .nv-nav-links {
                display: none;
            }

            .nv-container {
                padding: 0 20px;
            }

            .nv-footer {
                padding: 36px 20px 24px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    {{-- NAVBAR --}}
    <nav class="nv-navbar">
        <div class="nv-navbar-inner">
            <a href="{{ route('home') }}" class="nv-brand">NOIR<em>VÉ</em></a>
            <div class="nv-nav-links">
                <a href="{{ route('products.index', ['category' => 'women']) }}">Women</a>
                <a href="{{ route('products.index', ['category' => 'men']) }}">Men</a>
                <a href="{{ route('products.index') }}">All</a>
                <a href="{{ route('products.index', ['sort' => 'newest']) }}">New In</a>
            </div>
            <div class="nv-nav-icons">
                @auth
                    <a href="{{ route('orders.index') }}">Orders</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button type="submit"
                            style="background:none;border:none;font-family:'Jost',sans-serif;font-size:0.7rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--nv-gray);cursor:pointer;padding:0">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
                <a href="{{ route('cart.index') }}">
                    Bag
                    @auth
                        @php $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity') @endphp
                        @if ($cartCount > 0)
                            <span class="nv-cart-badge">{{ $cartCount }}</span>
                        @endif
                    @endauth
                </a>
            </div>
        </div>
    </nav>

    {{-- FLASH MESSAGES --}}
    @if (session('success') || session('error'))
        <div class="nv-container" style="padding-top:20px">
            @if (session('success'))
                <div class="nv-alert nv-alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="nv-alert nv-alert-error">{{ session('error') }}</div>
            @endif
        </div>
    @endif

    {{-- MAIN --}}
    @yield('content')

    {{-- FOOTER --}}
    <footer class="nv-footer">
        <div
            style="max-width:1400px;margin:0 auto;display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:2rem">
            <div>
                <div class="nv-footer-brand">NOIR<em style="font-style:italic;font-weight:300">VÉ</em></div>
                <p style="font-size:0.78rem;color:var(--nv-gray);margin-top:12px;max-width:280px;line-height:1.7">
                    Curated fashion for those who appreciate understated elegance. Quality over quantity.
                </p>
            </div>
            <div style="display:flex;gap:48px;flex-wrap:wrap">
                <div>
                    <p
                        style="font-size:0.62rem;letter-spacing:0.2em;text-transform:uppercase;margin-bottom:14px;font-weight:500">
                        Shop</p>
                    <p style="font-size:0.8rem;color:var(--nv-gray);margin-bottom:8px"><a
                            href="{{ route('products.index') }}">All Products</a></p>
                    <p style="font-size:0.8rem;color:var(--nv-gray);margin-bottom:8px"><a href="#">New
                            Arrivals</a></p>
                    <p style="font-size:0.8rem;color:var(--nv-gray)"><a href="#">Sale</a></p>
                </div>
                <div>
                    <p
                        style="font-size:0.62rem;letter-spacing:0.2em;text-transform:uppercase;margin-bottom:14px;font-weight:500">
                        Help</p>
                    <p style="font-size:0.8rem;color:var(--nv-gray);margin-bottom:8px"><a href="#">Size Guide</a>
                    </p>
                    <p style="font-size:0.8rem;color:var(--nv-gray);margin-bottom:8px"><a href="#">Returns</a></p>
                    <p style="font-size:0.8rem;color:var(--nv-gray)"><a href="#">Contact</a></p>
                </div>
            </div>
        </div>
        <div class="nv-footer-copy" style="max-width:1400px;margin:0 auto">
            © {{ date('Y') }} NOIRVÉ Fashion Store. All rights reserved.
        </div>
    </footer>
    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
