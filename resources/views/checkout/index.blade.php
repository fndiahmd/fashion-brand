@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
    <div class="nv-container" style="padding-top:48px;padding-bottom:80px">
        <p class="nv-label">Secure</p>
        <h1 class="nv-heading" style="margin-bottom:48px">Checkout</h1>

        <div style="display:grid;grid-template-columns:1fr 360px;gap:56px;align-items:start">
            {{-- FORM --}}
            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf

                <div style="margin-bottom:36px">
                    <p
                        style="font-size:0.65rem;letter-spacing:0.2em;text-transform:uppercase;font-weight:500;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--nv-border)">
                        Delivery Information
                    </p>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                        <div style="grid-column:1/-1">
                            <label class="nv-form-label">Recipient Name</label>
                            <input type="text" name="recipient_name"
                                value="{{ old('recipient_name', auth()->user()->name) }}" class="nv-form-control" required>
                            @error('recipient_name')
                                <p style="font-size:0.72rem;color:#8b2020;margin-top:4px">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="nv-form-label">Phone Number</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="nv-form-control"
                                required placeholder="08xx">
                            @error('phone')
                                <p style="font-size:0.72rem;color:#8b2020;margin-top:4px">{{ $message }}</p>
                            @enderror
                        </div>
                        <div style="grid-column:1/-1">
                            <label class="nv-form-label">Street Address</label>
                            <textarea name="address" class="nv-form-control" rows="2" required placeholder="Jl. Sudirman No. 123...">{{ old('address') }}</textarea>
                            @error('address')
                                <p style="font-size:0.72rem;color:#8b2020;margin-top:4px">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="nv-form-label">City</label>
                            <input type="text" name="city" value="{{ old('city') }}" class="nv-form-control"
                                required>
                        </div>
                        <div>
                            <label class="nv-form-label">Province</label>
                            <input type="text" name="province" value="{{ old('province') }}" class="nv-form-control"
                                required>
                        </div>
                        <div>
                            <label class="nv-form-label">Postal Code</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}"
                                class="nv-form-control" required maxlength="10">
                        </div>
                        <div>
                            <label class="nv-form-label">Notes (optional)</label>
                            <input type="text" name="notes" value="{{ old('notes') }}" class="nv-form-control"
                                placeholder="Leave at door, etc.">
                        </div>
                    </div>
                </div>

                <div style="margin-bottom:36px">
                    <p
                        style="font-size:0.65rem;letter-spacing:0.2em;text-transform:uppercase;font-weight:500;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--nv-border)">
                        Payment Method
                    </p>
                    <div style="display:flex;flex-direction:column;gap:12px">
                        @foreach (['bank_transfer' => 'Bank Transfer', 'ewallet' => 'E-Wallet (GoPay / OVO)', 'cod' => 'Cash on Delivery'] as $value => $label)
                            <label
                                style="display:flex;align-items:center;gap:14px;padding:16px;border:1px solid var(--nv-border);cursor:pointer;transition:border-color 0.2s"
                                onmouseenter="this.style.borderColor='var(--nv-black)'"
                                onmouseleave="this.style.borderColor='var(--nv-border)'">
                                <input type="radio" name="payment_method" value="{{ $value }}"
                                    {{ old('payment_method', 'bank_transfer') == $value ? 'checked' : '' }}
                                    style="accent-color:var(--nv-black)">
                                <div>
                                    <p style="font-size:0.85rem;margin:0">{{ $label }}</p>
                                    @if ($value === 'bank_transfer')
                                        <p style="font-size:0.72rem;color:var(--nv-gray);margin:0">BCA · Mandiri · BNI · BRI
                                        </p>
                                    @elseif($value === 'cod')
                                        <p style="font-size:0.72rem;color:var(--nv-gray);margin:0">Pay upon delivery. Max Rp
                                            2,000,000</p>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method')
                        <p style="font-size:0.72rem;color:#8b2020;margin-top:4px">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-nv" style="width:100%;text-align:center;padding:16px;font-size:0.72rem">
                    Place Order
                </button>
            </form>

            {{-- ORDER REVIEW --}}
            <div style="position:sticky;top:90px">
                <div style="background:var(--nv-light);padding:28px;margin-bottom:20px">
                    <p
                        style="font-size:0.65rem;letter-spacing:0.2em;text-transform:uppercase;font-weight:500;margin-bottom:20px">
                        Order Review</p>
                    @foreach ($items as $item)
                        <div
                            style="display:flex;justify-content:space-between;align-items:start;margin-bottom:14px;gap:12px">
                            <div style="display:flex;gap:12px;align-items:center">
                                <div
                                    style="width:50px;height:64px;background:var(--nv-border);flex-shrink:0;display:flex;align-items:center;justify-content:center">
                                    @if ($item->product->image)
                                        <img src="{{ $item->product->image_url }}"
                                            style="width:100%;height:100%;object-fit:cover">
                                    @else
                                        <i class="bi bi-image" style="color:var(--nv-gray);font-size:0.9rem"></i>
                                    @endif
                                </div>
                                <div>
                                    <p style="font-size:0.83rem;margin:0">{{ $item->product->name }}</p>
                                    <p style="font-size:0.72rem;color:var(--nv-gray);margin:0">× {{ $item->quantity }}</p>
                                </div>
                            </div>
                            <p style="font-size:0.85rem;white-space:nowrap">Rp
                                {{ number_format($item->subtotal(), 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                    <hr style="border:none;border-top:1px solid var(--nv-border);margin:20px 0">
                    <div
                        style="display:flex;justify-content:space-between;font-size:0.83rem;color:var(--nv-gray);margin-bottom:8px">
                        <span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div
                        style="display:flex;justify-content:space-between;font-size:0.83rem;color:var(--nv-gray);margin-bottom:16px">
                        <span>Shipping</span><span>Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:1rem;font-weight:500">
                        <span>Total</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
