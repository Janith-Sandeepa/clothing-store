@extends('layouts.app')
@section('title', 'Wishlist — FashionStore')
@section('content')
<div class="container py-5">
    <h1 class="section-title mb-1">My Wishlist</h1>
    <div class="section-line"></div>

    @if($wishlist->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-heart" style="font-size:4rem;color:#ddd"></i>
        <h4 class="mt-3 fw-normal">Your wishlist is empty</h4>
        <p class="text-muted">Save items you love for later.</p>
        <a href="{{ route('shop.index') }}" class="btn-primary-custom mt-2">Browse Products</a>
    </div>
    @else
    <div class="row g-3 mt-1">
        @foreach($wishlist as $item)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card shadow-sm">
                <div class="img-wrap">
                    @if($item->product->thumbnail)
                        <img src="{{ asset('storage/'.$item->product->thumbnail) }}" alt="{{ $item->product->name }}">
                    @else
                        <div style="width:100%;height:100%;background:#f0f0f0;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-image" style="font-size:3rem;color:#ccc"></i>
                        </div>
                    @endif
                    <div class="overlay-actions">
                        <form method="POST" action="{{ route('cart.add') }}" style="flex:1;display:contents">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="overlay-btn">
                                <i class="bi bi-bag-plus me-1"></i>Add to Cart
                            </button>
                        </form>
                        <form method="POST" action="{{ route('wishlist.toggle') }}" style="display:contents">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                            <button type="submit" class="overlay-btn" style="flex:0;padding:12px 16px">
                                <i class="bi bi-heart-fill" style="color:var(--accent-dark)"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <a href="{{ route('shop.show', $item->product->slug) }}" class="text-decoration-none">
                    <div class="px-2 pb-3">
                        <div class="product-name">{{ $item->product->name }}</div>
                        <div class="mt-1">
                            @if($item->product->sale_price)
                                <span class="product-price-new">${{ number_format($item->product->sale_price, 2) }}</span>
                                <span class="product-price-old ms-1">${{ number_format($item->product->price, 2) }}</span>
                            @else
                                <span class="product-price-regular">${{ number_format($item->product->price, 2) }}</span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
