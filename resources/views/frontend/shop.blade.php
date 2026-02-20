@extends('layouts.app')
@section('title', 'Shop — FashionStore')

@section('content')

<div style="background:#fff;border-bottom:1px solid var(--border);padding:20px 0">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-accent">Home</a></li>
                <li class="breadcrumb-item active">Shop</li>
            </ol>
        </nav>
        <h1 class="section-title mb-0" style="font-size:1.8rem">
            @if(request('search')) Search: "{{ request('search') }}"
            @elseif(request('category')) {{ ucfirst(str_replace('-',' ',request('category'))) }}
            @else All Products @endif
        </h1>
        <div class="text-muted small">{{ $products->total() }} products found</div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">

        <!-- SIDEBAR FILTERS -->
        <div class="col-lg-3">
            <div style="background:#fff;padding:24px;border:1px solid var(--border);position:sticky;top:80px">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="letter-spacing:1px">FILTERS</h6>
                    @if(request()->hasAny(['category','brand','min_price','max_price','size','color']))
                        <a href="{{ route('shop.index') }}" class="small text-decoration-none text-accent">Clear All</a>
                    @endif
                </div>

                <form method="GET" action="{{ route('shop.index') }}" id="filterForm">
                    @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif

                    <!-- Categories -->
                    <div class="mb-4">
                        <div class="fw-semibold mb-2 small" style="letter-spacing:.5px">CATEGORY</div>
                        @foreach($categories as $cat)
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="radio" name="category"
                                   value="{{ $cat->slug }}" id="cat{{ $cat->id }}"
                                   {{ request('category') == $cat->slug ? 'checked' : '' }}
                                   onchange="this.form.submit()">
                            <label class="form-check-label small" for="cat{{ $cat->id }}">{{ $cat->name }}</label>
                        </div>
                        @endforeach
                    </div>

                    <!-- Price -->
                    <div class="mb-4">
                        <div class="fw-semibold mb-2 small" style="letter-spacing:.5px">PRICE RANGE</div>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" name="min_price" placeholder="Min" min="0"
                                   value="{{ request('min_price') }}"
                                   class="form-control form-control-sm" style="border-radius:0">
                            <span>—</span>
                            <input type="number" name="max_price" placeholder="Max" min="0"
                                   value="{{ request('max_price') }}"
                                   class="form-control form-control-sm" style="border-radius:0">
                        </div>
                    </div>

                    <!-- Sizes -->
                    <div class="mb-4">
                        <div class="fw-semibold mb-2 small" style="letter-spacing:.5px">SIZE</div>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach(['XS','S','M','L','XL','XXL'] as $size)
                            <div>
                                <input type="radio" name="size" value="{{ $size }}" id="sz{{ $size }}"
                                       class="btn-check" {{ request('size') == $size ? 'checked' : '' }}>
                                <label class="btn btn-outline-secondary btn-sm px-2 py-1" for="sz{{ $size }}"
                                       style="border-radius:0;font-size:.75rem;min-width:36px">{{ $size }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Brands -->
                    <div class="mb-4">
                        <div class="fw-semibold mb-2 small" style="letter-spacing:.5px">BRAND</div>
                        @foreach($brands as $brand)
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="radio" name="brand"
                                   value="{{ $brand->slug }}" id="br{{ $brand->id }}"
                                   {{ request('brand') == $brand->slug ? 'checked' : '' }}>
                            <label class="form-check-label small" for="br{{ $brand->id }}">{{ $brand->name }}</label>
                        </div>
                        @endforeach
                    </div>

                    <button type="submit" class="btn-primary-custom w-100 text-center" style="display:block">Apply</button>
                </form>
            </div>
        </div>

        <!-- PRODUCTS GRID -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3" style="border-bottom:1px solid var(--border)">
                <span class="small text-muted">
                    @if($products->total() > 0)
                        Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }}
                    @endif
                </span>
                <select class="form-select form-select-sm border-0" style="background:#f5f5f5;width:auto;border-radius:0"
                        onchange="location.href='{{ route('shop.index') }}?'+new URLSearchParams({...Object.fromEntries(new URLSearchParams(location.search)),sort:this.value})">
                    <option value="newest"     {{ request('sort')=='newest'     ?'selected':'' }}>Newest First</option>
                    <option value="price_low"  {{ request('sort')=='price_low'  ?'selected':'' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort')=='price_high' ?'selected':'' }}>Price: High to Low</option>
                    <option value="popular"    {{ request('sort')=='popular'    ?'selected':'' }}>Most Popular</option>
                </select>
            </div>

            @if($products->count())
                <div class="row g-3">
                    @foreach($products as $product)
                        @include('frontend.partials.product-card')
                    @endforeach
                </div>
                <div class="mt-5 d-flex justify-content-center">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-search" style="font-size:4rem;color:#ddd"></i>
                    <h4 class="mt-3 fw-normal">No products found</h4>
                    <p class="text-muted">Try adjusting your filters.</p>
                    <a href="{{ route('shop.index') }}" class="btn-primary-custom">Clear Filters</a>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
