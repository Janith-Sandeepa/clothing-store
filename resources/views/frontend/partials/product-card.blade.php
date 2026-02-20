<div class="col-6 col-md-4 col-lg-3">
    <div class="product-card shadow-sm">
        <div class="img-wrap">
            @if($product->thumbnail)
                <img src="{{ asset('storage/'.$product->thumbnail) }}" alt="{{ $product->name }}" loading="lazy">
            @else
                <div style="width:100%;height:100%;background:#f0f0f0;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-image" style="font-size:3rem;color:#ccc"></i>
                </div>
            @endif

            @if($product->sale_price)
                <span class="badge-sale">-{{ $product->discount_percentage }}%</span>
            @elseif($product->is_new_arrival)
                <span class="badge-new">NEW</span>
            @endif

            <div class="overlay-actions">
                <form method="POST" action="{{ route('cart.add') }}" style="flex:1;display:contents">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="overlay-btn">
                        <i class="bi bi-bag-plus me-1"></i>Add to Cart
                    </button>
                </form>
                @auth
                <form method="POST" action="{{ route('wishlist.toggle') }}" style="display:contents">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="overlay-btn" style="flex:0;padding:12px 16px">
                        <i class="bi bi-heart"></i>
                    </button>
                </form>
                @endauth
            </div>
        </div>

        <a href="{{ route('shop.show', $product->slug) }}" class="text-decoration-none">
            <div class="px-2 pb-3">
                <div class="product-name">{{ $product->name }}</div>
                @if($product->brand)
                    <div style="font-size:.78rem;color:var(--text-muted)">{{ $product->brand->name }}</div>
                @endif
                <div class="d-flex align-items-center gap-2 mt-1">
                    @if($product->sale_price)
                        <span class="product-price-new">${{ number_format($product->sale_price, 2) }}</span>
                        <span class="product-price-old">${{ number_format($product->price, 2) }}</span>
                    @else
                        <span class="product-price-regular">${{ number_format($product->price, 2) }}</span>
                    @endif
                </div>
            </div>
        </a>
    </div>
</div>
