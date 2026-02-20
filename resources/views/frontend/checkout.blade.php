{{-- SAVE AS: resources/views/frontend/checkout.blade.php --}}
@extends('layouts.app')
@section('title', 'Checkout — FashionStore')
@section('content')
<div class="container py-5">
    <h1 class="section-title mb-1">Checkout</h1>
    <div class="section-line"></div>

    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <div class="row g-4 mt-1">
            <div class="col-lg-7">
                <div style="background:#fff;border:1px solid var(--border);padding:28px">
                    <h5 class="fw-bold mb-4">SHIPPING INFORMATION</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Full Name *</label>
                            <input type="text" name="full_name" required value="{{ old('full_name', auth()->user()->name) }}"
                                   class="form-control" style="border-radius:0">
                            @error('full_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Phone *</label>
                            <input type="text" name="phone" required value="{{ old('phone') }}"
                                   class="form-control" style="border-radius:0">
                            @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Street Address *</label>
                            <input type="text" name="address" required value="{{ old('address') }}"
                                   class="form-control" style="border-radius:0" placeholder="House number and street">
                            @error('address')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">City *</label>
                            <input type="text" name="city" required value="{{ old('city') }}"
                                   class="form-control" style="border-radius:0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">State *</label>
                            <input type="text" name="state" required value="{{ old('state') }}"
                                   class="form-control" style="border-radius:0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Postal Code *</label>
                            <input type="text" name="postal_code" required value="{{ old('postal_code') }}"
                                   class="form-control" style="border-radius:0">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Country</label>
                            <select name="country" class="form-select" style="border-radius:0">
                                <option value="US">United States</option>
                                <option value="UK">United Kingdom</option>
                                <option value="CA">Canada</option>
                                <option value="AU">Australia</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Order Notes (optional)</label>
                            <textarea name="notes" rows="3" class="form-control" style="border-radius:0;resize:none"
                                      placeholder="Special instructions..."></textarea>
                        </div>
                    </div>
                </div>

                <div style="background:#fff;border:1px solid var(--border);padding:24px;margin-top:16px">
                    <h5 class="fw-bold mb-3">PAYMENT METHOD</h5>
                    <div class="p-3 d-flex align-items-center gap-3" style="border:2px solid var(--primary)">
                        <input type="radio" name="payment_method" value="cod" id="cod" checked class="form-check-input mt-0">
                        <label for="cod" class="fw-semibold mb-0" style="cursor:pointer">
                            <i class="bi bi-cash-coin me-2 text-success fs-5"></i>Cash on Delivery
                        </label>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div style="background:#fff;border:1px solid var(--border);padding:24px;position:sticky;top:80px">
                    <h5 class="fw-bold mb-4">YOUR ORDER</h5>
                    @foreach($cart as $item)
                    <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                        <div style="width:60px;height:75px;background:#f5f5f5;flex-shrink:0;overflow:hidden;position:relative">
                            @if($item['thumbnail'])
                                <img src="{{ asset('storage/'.$item['thumbnail']) }}"
                                     style="width:100%;height:100%;object-fit:cover">
                            @endif
                            <span style="position:absolute;top:-6px;right:-6px;background:var(--primary);color:#fff;border-radius:50%;width:20px;height:20px;font-size:.65rem;display:flex;align-items:center;justify-content:center;font-weight:700">{{ $item['quantity'] }}</span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="small fw-semibold">{{ $item['name'] }}</div>
                            <div class="small text-muted">
                                @if($item['size']) Size: {{ $item['size'] }} @endif
                                @if($item['color']) / {{ ucfirst($item['color']) }} @endif
                            </div>
                        </div>
                        <div class="small fw-bold">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                    </div>
                    @endforeach

                    <div class="d-flex justify-content-between mb-2 small"><span>Subtotal</span><span>${{ number_format($subtotal, 2) }}</span></div>
                    @if($discount > 0)
                    <div class="d-flex justify-content-between mb-2 small text-success">
                        <span>Discount</span><span>-${{ number_format($discount, 2) }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2 small">
                        <span>Shipping</span>
                        <span class="{{ $shipping==0?'text-success':'' }}">{{ $shipping==0?'FREE':'$'.number_format($shipping,2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 small"><span>Tax (8%)</span><span>${{ number_format($tax, 2) }}</span></div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4 fw-bold fs-5">
                        <span>Total</span><span>${{ number_format($total, 2) }}</span>
                    </div>
                    <button type="submit" class="btn-primary-custom d-block w-100 text-center py-3">
                        <i class="bi bi-check-circle me-2"></i>Place Order
                    </button>
                    <p class="text-center text-muted small mt-3 mb-0">
                        <i class="bi bi-shield-lock me-1"></i>Your info is protected
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
