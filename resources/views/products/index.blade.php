@extends('layouts.app')
@section('title', 'Shop')

@section('content')

    {{-- HERO --}}
    <div style="background:var(--nv-light);padding:80px 40px;text-align:center;position:relative;overflow:hidden">
        <div style="max-width:600px;margin:0 auto">
            <p class="nv-label">SS 2026 Collection</p>
            <h1
                style="font-family:'Cormorant Garamond',serif;font-size:clamp(3rem,8vw,5.5rem);font-weight:300;line-height:1.0;margin-bottom:24px">
                The Art of<br><em style="font-style:italic">Understated</em><br>Elegance
            </h1>
            <p
                style="font-size:0.88rem;color:var(--nv-gray);margin-bottom:36px;line-height:1.8;max-width:360px;margin-left:auto;margin-right:auto">
                Curated pieces that speak in whispers. Designed for those who know the power of restraint.
            </p>
            <a href="#products" class="btn-nv" style="text-decoration:none">Shop Collection</a>
        </div>
    </div>

    {{-- PRODUCTS --}}
    <div id="products" class="nv-container nv-section">
        {{-- FILTER BAR --}}
        <div
            style="display:flex;align-items:center;justify-content:space-between;margin-bottom:48px;flex-wrap:wrap;gap:16px">
            <div>
                <p class="nv-label" style="margin-bottom:4px">Collection</p>
                <h2 class="nv-heading" style="font-size:1.8rem">All Products</h2>
            </div>
            <form method="GET" action="{{ route('products.index') }}"
                style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                    class="nv-form-control" style="width:180px;padding:8px 14px;font-size:0.82rem">
                <select name="category" class="nv-select" style="width:160px;padding:8px 14px;font-size:0.82rem">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                            {{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="sort" class="nv-select" style="width:150px;padding:8px 14px;font-size:0.82rem">
                    <option value="">Latest</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low–High
                    </option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High–Low
                    </option>
                </select>
                <button type="submit" class="btn-nv" style="padding:9px 20px">Filter</button>
                @if (request()->hasAny(['search', 'category', 'sort']))
                    <a href="{{ route('products.index') }}" class="btn-nv-outline" style="padding:8px 16px">Clear</a>
                @endif
            </form>
        </div>

        {{-- GRID --}}
        @if ($products->isEmpty())
            <div style="text-align:center;padding:80px 0;color:var(--nv-gray)">
                <p style="font-size:1.1rem">No products found.</p>
                <a href="{{ route('products.index') }}" class="btn-nv" style="margin-top:20px;text-decoration:none">View
                    All</a>
            </div>
        @else
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:32px">
                @foreach ($products as $product)
                    <div class="nv-product-card">
                        <a href="{{ route('products.show', $product->slug) }}">
                            <div class="nv-product-img">
                                @if ($product->image)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                @else
                                    <div class="nv-product-img-placeholder"><i class="bi bi-image"></i></div>
                                @endif
                                @if ($product->isOnSale())
                                    <span class="nv-badge nv-badge-sale">Sale −{{ $product->discountPercent() }}%</span>
                                @elseif($product->is_featured)
                                    <span class="nv-badge">New</span>
                                @endif
                            </div>
                        </a>
                        <p class="nv-product-category">{{ $product->category->name }}</p>
                        <p class="nv-product-name">
                            <a href="{{ route('products.show', $product->slug) }}"
                                style="color:inherit">{{ $product->name }}</a>
                        </p>
                        <p class="nv-product-price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                            @if ($product->isOnSale())
                                <span class="nv-price-old">Rp
                                    {{ number_format($product->original_price, 0, ',', '.') }}</span>
                            @endif
                        </p>
                    </div>
                @endforeach
            </div>

            {{-- PAGINATION --}}
            <div style="margin-top:48px;display:flex;justify-content:center">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
