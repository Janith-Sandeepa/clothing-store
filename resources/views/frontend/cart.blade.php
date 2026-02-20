@extends('layouts.app')
@section('title', 'Cart — FashionStore')

@section('content')
<div class="container py-5">
    <h1 class="section-title mb-1">Shopping Cart</h1>
    <div class="section-line"></div>

    @if(empty($cart))
    <div class="text-center py-5">
        <i class="bi bi-bag" style="font-size:5rem;color:#ddd"></i>
        <h4 class="mt-3 fw-normal">Your cart is empty</h4>
        <p class="text-muted">Add some products to get started!</p>
        <a href="{{ route('shop.index') }}" class="btn-primary-custom mt-2">Start Shopping</a>
    </div>
    @else
    <div class="row g-4 mt-1">
        <!-- CART ITEMS -->
        <div class="col-lg-8">
            <div style="background:#fff;border:1px solid var(--border)">
                @foreach($cart as $key => $item)
                <div class="p-4 border-bottom">
                    <div class="row align-items-center g-3">
                        <div class="col-md-6 col-8">
                            <div class="d-flex gap-3 align-items-center">
                                <div style="width:80px;height:100px;background:#f5f5f5;flex-shrink:0;overflow:hidden">
                                    @if($item['thumbnail'])
                                        <img src="{{ asset('storage/'.$item['thumbnail']) }}"
                                             style="width:100%;height:100%;object-fit:cover">
                                    @else
                                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center">
                                            <i class="bi bi-image text-muted fs-4"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $item['name'] }}</div>
                                    <div class="small text-muted mt-1">
                                        @if($item['size']) Size: {{ $item['size'] }} @endif
                                        @if($item['color']) / {{ ucfirst($item['color']) }} @endif
                                    </div>
                                    <form method="POST" action="{{ route('cart.remove', $key) }}" class="mt-2">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 small text-danger text-decoration-none">
                                            <i class="bi bi-trash3 me-1"></i>Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-4 text-center fw-semibold">
                            ${{ number_format($item['price'], 2) }}
                        </div>
                        <div class="col-md-2 col-6">
                            <form method="POST" action="{{ route('cart.update', $key) }}"
                                  class="d-flex align-items-center" style="border:1px solid var(--border);width:fit-content">
                                @csrf @method('PATCH')
                                <button type="button" class="btn border-0 px-2 py-1"
                                        onclick="const i=this.nextElementSibling;if(i.value>1){i.value--;i.closest('form').submit()}">−</button>
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                       min="1" max="10" class="form-control border-0 text-center p-1 fw-semibold"
                                       style="width:40px;border-radius:0"
                                       onchange="this.closest('form').submit()">
                                <button type="button" class="btn border-0 px-2 py-1"
                                        onclick="const i=this.previousElementSibling;if(i.value<10){i.value++;i.closest('form').submit()}">+</button>
                            </form>
                        </div>
                        <div class="col-md-2 col-6 text-end fw-bold">
                            ${{ number_format($item['price'] * $item['quantity'], 2) }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-3">
                <a href="{{ route('shop.index') }}" class="text-decoration-none small fw-semibold text-accent">
                    <i class="bi bi-arrow-left me-1"></i>Continue Shopping
                </a>
            </div>
        </div>

        <!-- ORDER SUMMARY -->
        <div class="col-lg-4">
            <div style="background:#fff;border:1px solid var(--border);padding:24px;position:sticky;top:80px">
                <h5 class="fw-bold mb-4" style="letter-spacing:.5px">ORDER SUMMARY</h5>

                <div class="d-flex justify-content-between mb-3 small">
                    <span>Subtotal ({{ count($cart) }} items)</span>
                    <span class="fw-semibold">${{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 small">
                    <span>Shipping</span>
                    <span class="fw-semibold {{ $shipping == 0 ? 'text-success' : '' }}">
                        {{ $shipping == 0 ? 'FREE' : '$'.number_format($shipping,2) }}
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-3 small">
                    <span>Tax (8%)</span>
                    <span class="fw-semibold">${{ number_format($tax, 2) }}</span>
                </div>

                @if(session('coupon'))
                <div class="d-flex justify-content-between mb-2 small text-success">
                    <span><i class="bi bi-tag me-1"></i>Coupon "{{ session('coupon.code') }}"</span>
                    <span>-${{ number_format(session('coupon.discount'), 2) }}</span>
                </div>
                <form method="POST" action="{{ route('cart.coupon.remove') }}" class="mb-3">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-link p-0 small text-danger text-decoration-none">Remove coupon</button>
                </form>
                @else
                <form method="POST" action="{{ route('cart.coupon.apply') }}" class="mb-3">
                    @csrf
                    <div class="d-flex gap-2">
                        <input type="text" name="coupon_code" placeholder="Coupon code"
                               class="form-control form-control-sm" style="border-radius:0">
                        <button type="submit" class="btn btn-sm px-3"
                                style="background:var(--primary);color:#fff;border-radius:0;white-space:nowrap">Apply</button>
                    </div>
                </form>
                @endif

                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold fs-5">Total</span>
                    <span class="fw-bold fs-5">${{ number_format($total - session('coupon.discount', 0), 2) }}</span>
                </div>

                @auth
                <a href="{{ route('checkout.index') }}" class="btn-primary-custom d-block text-center py-3">
                    Proceed to Checkout <i class="bi bi-arrow-right ms-1"></i>
                </a>
                @else
                <a href="{{ route('login') }}" class="btn-primary-custom d-block text-center py-3">
                    Login to Checkout
                </a>
                @endauth

                <div class="mt-3 text-center small text-muted">
                    <i class="bi bi-shield-check me-1"></i>Secure &amp; Encrypted Checkout
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
