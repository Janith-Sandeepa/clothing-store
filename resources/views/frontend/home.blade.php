@extends('layouts.app')
@section('title', 'FashionStore — Style Redefined')

@section('content')

<!-- HERO -->
<section class="hero">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <p style="color:var(--accent);font-weight:600;letter-spacing:3px;font-size:.85rem;margin-bottom:16px">NEW COLLECTION 2025</p>
                <h1 class="hero-title">
                    Dress to<br><span>Express</span><br>Yourself
                </h1>
                <p class="hero-subtitle">Curated pieces for the modern wardrobe.<br>Discover your personal style.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('shop.index') }}" class="btn-primary-custom">Shop Now</a>
                    <a href="{{ route('shop.index', ['category'=>'new-in']) }}" class="btn-outline-custom">New Arrivals</a>
                </div>
                <div class="d-flex gap-4 mt-5">
                    <div>
                        <div style="font-family:'Playfair Display',serif;font-size:1.8rem;color:#fff;font-weight:700">500+</div>
                        <div style="color:rgba(255,255,255,.5);font-size:.85rem">Products</div>
                    </div>
                    <div style="border-left:1px solid rgba(255,255,255,.2);padding-left:1.5rem">
                        <div style="font-family:'Playfair Display',serif;font-size:1.8rem;color:#fff;font-weight:700">50+</div>
                        <div style="color:rgba(255,255,255,.5);font-size:.85rem">Brands</div>
                    </div>
                    <div style="border-left:1px solid rgba(255,255,255,.2);padding-left:1.5rem">
                        <div style="font-family:'Playfair Display',serif;font-size:1.8rem;color:#fff;font-weight:700">10k+</div>
                        <div style="color:rgba(255,255,255,.5);font-size:.85rem">Customers</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <div style="width:400px;max-width:100%;height:500px;background:rgba(232,180,184,.1);border:1px solid rgba(232,180,184,.2);display:inline-flex;align-items:center;justify-content:center;position:relative">
                    <i class="bi bi-bag-heart" style="font-size:5rem;color:rgba(255,255,255,.2)"></i>
                    <div style="position:absolute;top:-20px;right:-20px;background:var(--accent);color:var(--primary);padding:20px;font-family:'Playfair Display',serif;font-weight:700;text-align:center">
                        UP TO<br><span style="font-size:2rem">50%</span><br>OFF
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ANNOUNCEMENT BAR -->
<div style="background:var(--accent);color:var(--primary);text-align:center;padding:10px;font-size:.85rem;font-weight:600;letter-spacing:1px">
    🚚 FREE SHIPPING on orders over $100 &nbsp;|&nbsp; Use code <strong>SAVE10</strong> for 10% off
</div>

<!-- CATEGORIES -->
@if($categories->count())
<section class="py-5 mt-2">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title">Shop by Category</h2>
                <div class="section-line"></div>
            </div>
            <a href="{{ route('shop.index') }}" class="text-decoration-none small fw-semibold text-accent">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            @foreach($categories as $category)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('shop.index', ['category'=>$category->slug]) }}" class="category-card">
                    @if($category->image)
                        <img src="{{ asset('storage/'.$category->image) }}" alt="{{ $category->name }}">
                    @else
                        <div style="width:100%;height:100%;background:linear-gradient(135deg,#1a1a2e,#2d2b55);min-height:150px"></div>
                    @endif
                    <div class="cat-overlay">
                        <span class="cat-name">{{ $category->name }}</span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- FEATURED PRODUCTS -->
@if($featuredProducts->count())
<section class="py-5" style="background:#fff">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title">Featured Picks</h2>
                <div class="section-line"></div>
            </div>
            <a href="{{ route('shop.index') }}" class="text-decoration-none small fw-semibold text-accent">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            @foreach($featuredProducts as $product)
                @include('frontend.partials.product-card')
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- PROMO BANNER -->
<section style="background:var(--primary);padding:80px 0">
    <div class="container text-center">
        <p style="color:var(--accent);font-weight:600;letter-spacing:3px;font-size:.85rem">LIMITED TIME OFFER</p>
        <h2 style="font-family:'Playfair Display',serif;color:#fff;font-size:2.5rem;margin:16px 0">
            End of Season <span style="color:var(--accent)">Sale</span>
        </h2>
        <p style="color:rgba(255,255,255,.6);margin-bottom:2rem">Massive discounts on selected styles.</p>
        <a href="{{ route('shop.index', ['sale'=>1]) }}" class="btn-primary-custom px-5">Shop Sale</a>
    </div>
</section>

<!-- NEW ARRIVALS -->
@if($newArrivals->count())
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title">New Arrivals</h2>
                <div class="section-line"></div>
            </div>
            <a href="{{ route('shop.index', ['category'=>'new-in']) }}" class="text-decoration-none small fw-semibold text-accent">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            @foreach($newArrivals as $product)
                @include('frontend.partials.product-card')
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- FEATURES STRIP -->
<section style="background:#fff;border-top:1px solid var(--border);padding:40px 0">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <i class="bi bi-truck fs-2 mb-2 d-block text-accent"></i>
                <div class="fw-semibold small">Free Shipping</div>
                <div class="text-muted" style="font-size:.8rem">Orders over $100</div>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-arrow-repeat fs-2 mb-2 d-block text-accent"></i>
                <div class="fw-semibold small">Easy Returns</div>
                <div class="text-muted" style="font-size:.8rem">30-day policy</div>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-shield-check fs-2 mb-2 d-block text-accent"></i>
                <div class="fw-semibold small">Secure Payment</div>
                <div class="text-muted" style="font-size:.8rem">100% secure</div>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-headset fs-2 mb-2 d-block text-accent"></i>
                <div class="fw-semibold small">24/7 Support</div>
                <div class="text-muted" style="font-size:.8rem">Always here to help</div>
            </div>
        </div>
    </div>
</section>

@endsection
