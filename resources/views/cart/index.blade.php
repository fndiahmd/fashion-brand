@extends('layouts.app')
@section('title', 'Shopping Bag')

@section('content')
    <div class="nv-container" style="padding-top:48px;padding-bottom:80px">
        <p class="nv-label">Your</p>
        <h1 class="nv-heading" style="margin-bottom:48px">Shopping Bag
            @if ($items->count() > 0)
                <span
                    style="font-family:'Jost',sans-serif;font-size:1rem;font-weight:300;color:var(--nv-gray);margin-left:12px">({{ $items->sum('quantity') }}
                    items)</span>
            @endif
        </h1>

        @if ($items->isEmpty())
            <div style="text-align:center;padding:80px 0">
                <i class="bi bi-bag" style="font-size:3rem;color:var(--nv-border);display:block;margin-bottom:24px"></i>
                <p style="font-size:1rem;color:var(--nv-gray);margin-bottom:32px">Your bag is empty.</p>
                <a href="{{ route('products.index') }}" class="btn-nv" style="text-decoration:none">Continue Shopping</a>
            </div>
        @else
            <div style="display:grid;grid-template-columns:1fr 340px;gap:48px;align-items:start">
                {{-- ITEMS --}}
                <div>
                    @foreach ($items as $item)
                        <div style="display:flex;gap:24px;padding:28px 0;border-bottom:1px solid var(--nv-border)">
                            <div
                                style="width:100px;height:130px;background:var(--nv-light);flex-shrink:0;display:flex;align-items:center;justify-content:center">
                                @if ($item->product->image)
                                    <img src="{{ $item->product->image_url }}"
                                        style="width:100%;height:100%;object-fit:cover">
                                @else
                                    <i class="bi bi-image" style="font-size:1.8rem;color:var(--nv-border)"></i>
                                @endif
                            </div>
                            <div style="flex:1">
                                <p
                                    style="font-size:0.65rem;letter-spacing:0.16em;text-transform:uppercase;color:var(--nv-gray);margin-bottom:4px">
                                    {{ $item->product->category->name }}</p>
                                <p style="font-size:0.95rem;font-weight:400;margin-bottom:16px">{{ $item->product->name }}
                                </p>
                                <div
                                    style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
                                    <form method="POST" action="{{ route('cart.update', $item) }}"
                                        style="display:flex;align-items:center;gap:0">
                                        @csrf @method('PATCH')
                                        <button type="button"
                                            onclick="this.form.quantity.value=Math.max(1,parseInt(this.form.quantity.value)-1);this.form.submit()"
                                            style="width:32px;height:32px;border:1px solid var(--nv-border);background:transparent;cursor:pointer">−</button>
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                            max="10"
                                            style="width:44px;height:32px;border-top:1px solid var(--nv-border);border-bottom:1px solid var(--nv-border);border-left:none;border-right:none;text-align:center;font-family:'Jost',sans-serif;font-size:0.85rem;background:transparent"
                                            onchange="this.form.submit()">
                                        <button type="button"
                                            onclick="this.form.quantity.value=Math.min(10,parseInt(this.form.quantity.value)+1);this.form.submit()"
                                            style="width:32px;height:32px;border:1px solid var(--nv-border);background:transparent;cursor:pointer">+</button>
                                    </form>
                                    <div style="display:flex;align-items:center;gap:20px">
                                        <form method="POST" action="{{ route('cart.remove', $item) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                style="background:none;border:none;font-family:'Jost',sans-serif;font-size:0.65rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--nv-gray);cursor:pointer;padding:0">Remove</button>
                                        </form>
                                        <p style="font-size:1rem;font-weight:400">Rp
                                            {{ number_format($item->subtotal(), 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div style="margin-top:24px">
                        <a href="{{ route('products.index') }}"
                            style="font-size:0.7rem;letter-spacing:0.18em;text-transform:uppercase;color:var(--nv-gray);text-decoration:none">
                            ← Continue Shopping
                        </a>
                    </div>
                </div>

                {{-- ORDER SUMMARY --}}
                <div style="background:var(--nv-light);padding:28px;position:sticky;top:90px">
                    <p
                        style="font-size:0.65rem;letter-spacing:0.2em;text-transform:uppercase;font-weight:500;margin-bottom:24px">
                        Order Summary</p>
                    <div
                        style="display:flex;justify-content:space-between;font-size:0.85rem;color:var(--nv-gray);margin-bottom:12px">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div
                        style="display:flex;justify-content:space-between;font-size:0.85rem;color:var(--nv-gray);margin-bottom:20px">
                        <span>Shipping</span>
                        <span>Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                    </div>
                    <div
                        style="border-top:1px solid var(--nv-border);padding-top:16px;display:flex;justify-content:space-between;font-size:1rem;font-weight:500;margin-bottom:28px">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="btn-nv"
                        style="text-decoration:none;display:block;text-align:center;padding:15px">
                        Proceed to Checkout
                    </a>
                    <p style="font-size:0.72rem;color:var(--nv-gray);margin-top:16px;line-height:1.7;text-align:center">
                        Free shipping on orders above Rp 500.000. Estimated delivery 3–5 working days.
                    </p>
                </div>
            </div>
        @endif
    </div>
@endsection
