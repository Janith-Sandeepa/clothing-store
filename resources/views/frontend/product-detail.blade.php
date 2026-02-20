@extends('layouts.app')
@section('title', $product->name . ' — FashionStore')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-accent">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop.index') }}" class="text-decoration-none text-accent">Shop</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop.index', ['category'=>$product->category->slug]) }}" class="text-decoration-none text-accent">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- IMAGES -->
        <div class="col-lg-6">
            <div id="productCarousel" class="carousel slide">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div style="background:#f5f5f5;aspect-ratio:3/4;overflow:hidden;display:flex;align-items:center;justify-content:center">
                            @if($product->thumbnail)
                                <img src="{{ asset('storage/'.$product->thumbnail) }}" alt="{{ $product->name }}"
                                     style="width:100%;height:100%;object-fit:cover">
                            @else
                                <i class="bi bi-image" style="font-size:5rem;color:#ccc"></i>
                            @endif
                        </div>
                    </div>
                    @foreach($product->images as $img)
                    <div class="carousel-item">
                        <div style="background:#f5f5f5;aspect-ratio:3/4;overflow:hidden">
                            <img src="{{ asset('storage/'.$img->image) }}" alt="{{ $product->name }}"
                                 style="width:100%;height:100%;object-fit:cover">
                        </div>
                    </div>
                    @endforeach
                </div>
                @if($product->images->count() > 0)
                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
                @endif
            </div>
        </div>

        <!-- PRODUCT INFO -->
        <div class="col-lg-6">
            @if($product->brand)
                <div class="text-muted small mb-1 fw-semibold" style="letter-spacing:1px">{{ strtoupper($product->brand->name) }}</div>
            @endif
            <h1 style="font-family:'Playfair Display',serif;font-size:2rem">{{ $product->name }}</h1>

            <!-- Price -->
            <div class="mb-4">
                @if($product->sale_price)
                    <span style="font-size:2rem;font-weight:700;color:var(--accent-dark)">${{ number_format($product->sale_price, 2) }}</span>
                    <span class="text-muted text-decoration-line-through ms-2 fs-5">${{ number_format($product->price, 2) }}</span>
                    <span class="badge ms-2 px-2 py-1" style="background:var(--accent-dark);color:#fff;border-radius:0;font-size:.8rem">
                        SAVE {{ $product->discount_percentage }}%
                    </span>
                @else
                    <span style="font-size:2rem;font-weight:700;color:var(--primary)">${{ number_format($product->price, 2) }}</span>
                @endif
            </div>

            @if($product->short_description)
                <p class="text-muted mb-4">{{ $product->short_description }}</p>
            @endif

            <form method="POST" action="{{ route('cart.add') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <!-- Sizes -->
                @if($product->sizes && count($product->sizes) > 0)
                <div class="mb-4">
                    <span class="fw-semibold small d-block mb-2" style="letter-spacing:.5px">SELECT SIZE</span>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($product->sizes as $size)
                        <div>
                            <input type="radio" name="size" value="{{ $size }}" id="s{{ $size }}" class="btn-check">
                            <label class="btn btn-outline-secondary px-3 py-2" for="s{{ $size }}"
                                   style="border-radius:0;font-size:.85rem;min-width:48px">{{ $size }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Colors -->
                @if($product->colors && count($product->colors) > 0)
                <div class="mb-4">
                    <span class="fw-semibold small d-block mb-2" style="letter-spacing:.5px">
                        SELECT COLOR: <span id="selColor" class="text-muted fw-normal"></span>
                    </span>
                    <div class="d-flex flex-wrap gap-2">
                        @php
                        $colorMap = ['black'=>'#000','white'=>'#fff','grey'=>'#888','red'=>'#dc2626',
                                     'blue'=>'#2563eb','pink'=>'#ec4899','yellow'=>'#eab308',
                                     'green'=>'#16a34a','navy'=>'#1e3a5f','beige'=>'#d4b896'];
                        @endphp
                        @foreach($product->colors as $color)
                        <div>
                            <input type="radio" name="color" value="{{ $color }}" id="c{{ $color }}" class="btn-check"
                                   onchange="document.getElementById('selColor').textContent='{{ ucfirst($color) }}'">
                            <label for="c{{ $color }}" title="{{ ucfirst($color) }}"
                                   style="width:32px;height:32px;border-radius:50%;display:block;cursor:pointer;
                                          background:{{ $colorMap[$color] ?? '#ccc' }};
                                          border:2px solid #ddd"></label>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Quantity -->
                <div class="mb-4">
                    <span class="fw-semibold small d-block mb-2" style="letter-spacing:.5px">QUANTITY</span>
                    <div class="d-flex align-items-center" style="border:1px solid var(--border);width:fit-content">
                        <button type="button" class="btn border-0 px-3 py-2"
                                onclick="const q=document.getElementById('qty');if(q.value>1)q.value--">−</button>
                        <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $product->stock }}"
                               class="form-control border-0 text-center fw-semibold" style="width:60px;border-radius:0">
                        <button type="button" class="btn border-0 px-3 py-2"
                                onclick="const q=document.getElementById('qty');if(q.value<{{ $product->stock }})q.value++">+</button>
                    </div>
                    <div class="small mt-1">
                        @if($product->stock > 10)
                            <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>In Stock ({{ $product->stock }} available)</span>
                        @elseif($product->stock > 0)
                            <span class="text-warning"><i class="bi bi-exclamation-circle-fill me-1"></i>Only {{ $product->stock }} left!</span>
                        @else
                            <span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i>Out of Stock</span>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-flex gap-3">
                    @if($product->stock > 0)
                    <button type="submit" class="btn-primary-custom py-3 flex-grow-1 text-center">
                        <i class="bi bi-bag-plus me-2"></i>Add to Cart
                    </button>
                    @else
                    <button disabled class="btn btn-secondary flex-grow-1 py-3" style="border-radius:0">Out of Stock</button>
                    @endif

                    @auth
                    <form method="POST" action="{{ route('wishlist.toggle') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="btn py-3 px-3"
                                style="border:1px solid var(--border);border-radius:0;color:{{ $inWishlist ? 'var(--accent-dark)' : 'var(--primary)' }}">
                            <i class="bi bi-heart{{ $inWishlist ? '-fill' : '' }} fs-5"></i>
                        </button>
                    </form>
                    @endauth
                </div>
            </form>

            <div class="mt-4 pt-4 border-top small text-muted">
                @if($product->sku)<div class="mb-1"><strong>SKU:</strong> {{ $product->sku }}</div>@endif
                <div><strong>Category:</strong>
                    <a href="{{ route('shop.index', ['category'=>$product->category->slug]) }}"
                       class="text-decoration-none text-accent">{{ $product->category->name }}</a>
                </div>
            </div>
        </div>
    </div>

    <!-- TABS: Description & Reviews -->
    <div class="mt-5 pt-4 border-top">
        <ul class="nav nav-tabs border-0 mb-4">
            <li class="nav-item">
                <a class="nav-link active border-0 fw-semibold px-0 me-4" data-bs-toggle="tab" href="#desc"
                   style="border-bottom:2px solid var(--primary) !important;border-radius:0;color:var(--primary)">
                    Description
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link border-0 fw-semibold px-0" data-bs-toggle="tab" href="#reviews"
                   style="color:var(--text-muted);border-radius:0">
                    Reviews ({{ $product->reviews->count() }})
                </a>
            </li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="desc">
                <div class="col-lg-8">
                    <p class="text-muted lh-lg">{{ $product->description ?? 'No description available.' }}</p>
                </div>
            </div>
            <div class="tab-pane fade" id="reviews">
                @forelse($product->reviews as $review)
                <div class="mb-4 pb-4 border-bottom">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>{{ $review->user->name }}</strong>
                            <div class="mt-1">
                                @for($i=1;$i<=5;$i++)
                                    <i class="bi bi-star{{ $i<=$review->rating?'-fill':'' }}" style="color:#f59e0b;font-size:.85rem"></i>
                                @endfor
                            </div>
                        </div>
                        <span class="small text-muted">{{ $review->created_at->diffForHumans() }}</span>
                    </div>
                    @if($review->title)<p class="fw-semibold mt-2 mb-1">{{ $review->title }}</p>@endif
                    @if($review->body)<p class="text-muted mb-0">{{ $review->body }}</p>@endif
                </div>
                @empty
                <p class="text-muted">No reviews yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- RELATED PRODUCTS -->
    @if($relatedProducts->count())
    <div class="mt-5 pt-4 border-top">
        <h3 class="section-title mb-1">You May Also Like</h3>
        <div class="section-line"></div>
        <div class="row g-3 mt-1">
            @foreach($relatedProducts as $product)
                @include('frontend.partials.product-card')
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
