@extends('layouts.app')
@section('title', 'Order #' . $order->order_number)

@section('content')
    <div class="nv-container" style="padding-top:48px;padding-bottom:80px;max-width:800px">
        <a href="{{ route('orders.index') }}"
            style="font-size:0.7rem;letter-spacing:0.16em;text-transform:uppercase;color:var(--nv-gray)">← Back to Orders</a>
        <div style="display:flex;justify-content:space-between;align-items:start;margin:32px 0 40px;flex-wrap:wrap;gap:16px">
            <div>
                <p class="nv-label">Order</p>
                <h1 class="nv-heading" style="font-size:2rem">#{{ $order->order_number }}</h1>
            </div>
            <span class="nv-status nv-status-{{ $order->status }}"
                style="font-size:0.72rem;padding:6px 16px">{{ $order->statusLabel() }}</span>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:36px">
            <div style="background:var(--nv-light);padding:20px 24px">
                <p
                    style="font-size:0.6rem;letter-spacing:0.2em;text-transform:uppercase;margin-bottom:14px;font-weight:500">
                    Delivery Address</p>
                <p style="font-size:0.88rem;line-height:1.8;color:var(--nv-gray)">
                    {{ $order->recipient_name }}<br>
                    {{ $order->phone }}<br>
                    {{ $order->address }}<br>
                    {{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}
                </p>
            </div>
            <div style="background:var(--nv-light);padding:20px 24px">
                <p
                    style="font-size:0.6rem;letter-spacing:0.2em;text-transform:uppercase;margin-bottom:14px;font-weight:500">
                    Payment</p>
                <p style="font-size:0.88rem;color:var(--nv-gray)">
                    {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</p>
                <p style="font-size:0.68rem;color:var(--nv-gray);margin-top:8px;letter-spacing:0.1em">Placed:
                    {{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>

        <div style="border:1px solid var(--nv-border);margin-bottom:24px">
            <div style="padding:16px 20px;border-bottom:1px solid var(--nv-border)">
                <p style="font-size:0.6rem;letter-spacing:0.2em;text-transform:uppercase;font-weight:500">Items Ordered</p>
            </div>
            @foreach ($order->items as $item)
                <div
                    style="display:flex;justify-content:space-between;align-items:center;padding:18px 20px;border-bottom:1px solid var(--nv-border);gap:12px">
                    <div style="display:flex;gap:16px;align-items:center">
                        <div
                            style="width:60px;height:78px;background:var(--nv-light);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            @if ($item->product->image)
                                <img src="{{ $item->product->image_url }}" style="width:100%;height:100%;object-fit:cover">
                            @else
                                <i class="bi bi-image" style="color:var(--nv-border)"></i>
                            @endif
                        </div>
                        <div>
                            <p style="font-size:0.9rem;margin-bottom:4px">{{ $item->product->name }}</p>
                            <p style="font-size:0.75rem;color:var(--nv-gray)">Quantity: {{ $item->quantity }} · Rp
                                {{ number_format($item->price, 0, ',', '.') }} each</p>
                        </div>
                    </div>
                    <p style="font-size:0.95rem;white-space:nowrap;font-weight:400">Rp
                        {{ number_format($item->subtotal(), 0, ',', '.') }}</p>
                </div>
            @endforeach
            <div style="padding:20px;display:flex;flex-direction:column;gap:8px">
                <div style="display:flex;justify-content:space-between;font-size:0.83rem;color:var(--nv-gray)">
                    <span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:0.83rem;color:var(--nv-gray)">
                    <span>Shipping</span><span>Rp {{ number_format($order->shipping, 0, ',', '.') }}</span>
                </div>
                <div
                    style="display:flex;justify-content:space-between;font-size:1rem;font-weight:500;border-top:1px solid var(--nv-border);padding-top:12px;margin-top:4px">
                    <span>Total</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <a href="{{ route('products.index') }}" class="btn-nv-outline" style="text-decoration:none">Continue Shopping</a>
    </div>
@endsection
