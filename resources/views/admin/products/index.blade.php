@extends('admin.layouts.app')
@section('title','Products')
@section('page-title','Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">
    <form method="GET" class="d-flex gap-2 flex-wrap">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
               class="form-control" style="max-width:220px">
        <select name="category" class="form-select" style="width:auto">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary px-4">Filter</button>
        @if(request()->hasAny(['search','category']))
            <a href="{{ route('admin.products.index') }}" class="btn" style="background:#f5f5f5;border:1px solid var(--border)">Clear</a>
        @endif
    </form>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary px-4">
        <i class="bi bi-plus-lg me-1"></i>Add Product
    </a>
</div>

<div class="admin-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th><th>Product</th><th>Category</th>
                    <th>Price</th><th>Stock</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:48px;height:60px;background:#f5f5f5;overflow:hidden;flex-shrink:0">
                                @if($product->thumbnail)
                                    <img src="{{ asset('storage/'.$product->thumbnail) }}" style="width:100%;height:100%;object-fit:cover">
                                @endif
                            </div>
                            <div>
                                <div class="fw-semibold small">{{ $product->name }}</div>
                                @if($product->sku)<div class="text-muted" style="font-size:.75rem">SKU: {{ $product->sku }}</div>@endif
                            </div>
                        </div>
                    </td>
                    <td class="small">{{ $product->category->name }}</td>
                    <td>
                        @if($product->sale_price)
                            <div class="fw-semibold small text-danger">${{ number_format($product->sale_price,2) }}</div>
                            <div class="text-muted text-decoration-line-through" style="font-size:.75rem">${{ number_format($product->price,2) }}</div>
                        @else
                            <div class="fw-semibold small">${{ number_format($product->price,2) }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $product->stock>10?'bg-success':($product->stock>0?'bg-warning text-dark':'bg-danger') }}"
                              style="border-radius:2px">{{ $product->stock }}</span>
                    </td>
                    <td>
                        <span class="badge {{ $product->is_active?'bg-success':'bg-secondary' }}" style="border-radius:2px;font-size:.7rem">
                            {{ $product->is_active?'Active':'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.products.edit',$product) }}" class="btn btn-sm px-2" style="background:#dbeafe;color:#1e40af;border:none;font-size:.78rem">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="{{ route('shop.show',$product->slug) }}" target="_blank" class="btn btn-sm px-2" style="background:#f5f5f5;border:none;font-size:.78rem">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.products.destroy',$product) }}"
                                  onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm px-2" style="background:#fee2e2;color:#991b1b;border:none;font-size:.78rem">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-box-seam d-block fs-1 mb-2"></i>
                        No products found.
                        <a href="{{ route('admin.products.create') }}" style="color:var(--accent-dark)">Add your first product</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="px-4 py-3 border-top">{{ $products->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
