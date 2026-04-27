@extends('layouts.app')
@section('title', 'My Orders')

@section('content')
    <div class="nv-container" style="padding-top:48px;padding-bottom:80px">
        <p class="nv-label">Your</p>
        <h1 class="nv-heading" style="margin-bottom:48px">Order History</h1>

        @if ($orders->isEmpty())
            <div style="text-align:center;padding:80px 0">
                <i class="bi bi-receipt" style="font-size:3rem;color:var(--nv-border);display:block;margin-bottom:24px"></i>
                <p style="color:var(--nv-gray);margin-bottom:32px">You haven't placed any orders yet.</p>
                <a href="{{ route('products.index') }}" class="btn-nv" style="text-decoration:none">Start Shopping</a>
            </div>
        @else
            <div style="display:flex;flex-direction:column;gap:16px">
                @foreach ($orders as $order)
                    <div style="border:1px solid var(--nv-border);padding:24px 28px">
                        <div
                            style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:12px;margin-bottom:20px">
                            <div>
                                <p
                                    style="font-size:0.72rem;letter-spacing:0.16em;text-transform:uppercase;color:var(--nv-gray);margin-bottom:4px">
                                    Order Number</p>
                                <p style="font-size:1rem;font-weight:400">#{{ $order->order_number }}</p>
                            </div>
                            <div style="text-align:right">
                                <span class="nv-status nv-status-{{ $order->status }}">{{ $order->statusLabel() }}</span>
                                <p style="font-size:0.75rem;color:var(--nv-gray);margin-top:6px">
                                    {{ $order->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
                            <div style="display:flex;gap:8px;flex-wrap:wrap">
                                @foreach ($order->items->take(3) as $item)
                                    <div style="font-size:0.8rem;color:var(--nv-gray)">
                                        {{ $item->product->name }} × {{ $item->quantity }}@if (!$loop->last)
                                            ,
                                        @endif
                                    </div>
                                @endforeach
                                @if ($order->items->count() > 3)
                                    <span style="font-size:0.8rem;color:var(--nv-gray)">+{{ $order->items->count() - 3 }}
                                        more</span>
                                @endif
                            </div>
                            <div style="display:flex;align-items:center;gap:24px">
                                <p style="font-size:1rem;font-weight:500">Rp {{ number_format($order->total, 0, ',', '.') }}
                                </p>
                                <a href="{{ route('orders.show', $order) }}"
                                    style="font-size:0.68rem;letter-spacing:0.16em;text-transform:uppercase;color:var(--nv-gray);border-bottom:1px solid var(--nv-border);padding-bottom:2px">View
                                    Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div style="margin-top:32px">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
