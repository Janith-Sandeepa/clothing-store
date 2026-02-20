@extends('admin.layouts.app')
@section('title','Edit Product')
@section('page-title','Edit Product')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.products.index') }}" class="btn" style="background:#f5f5f5;border:1px solid var(--border)">
        <i class="bi bi-arrow-left me-1"></i>Back to Products
    </a>
</div>

<form method="POST" action="{{ route('admin.products.update',$product) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-xl-8">
            <div style="background:#fff;border:1px solid var(--border);padding:24px;margin-bottom:16px">
                <h6 class="fw-bold mb-4">Basic Information</h6>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name',$product->name) }}" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Short Description</label>
                    <input type="text" name="short_description" value="{{ old('short_description',$product->short_description) }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Full Description</label>
                    <textarea name="description" rows="5" class="form-control">{{ old('description',$product->description) }}</textarea>
                </div>
            </div>

            <div style="background:#fff;border:1px solid var(--border);padding:24px;margin-bottom:16px">
                <h6 class="fw-bold mb-4">Pricing & Inventory</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Regular Price ($) *</label>
                        <input type="number" name="price" value="{{ old('price',$product->price) }}" required step="0.01" min="0" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Sale Price ($)</label>
                        <input type="number" name="sale_price" value="{{ old('sale_price',$product->sale_price) }}" step="0.01" min="0" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Stock *</label>
                        <input type="number" name="stock" value="{{ old('stock',$product->stock) }}" required min="0" class="form-control">
                    </div>
                </div>
            </div>

            <div style="background:#fff;border:1px solid var(--border);padding:24px">
                <h6 class="fw-bold mb-4">Sizes & Colors</h6>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Sizes</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(['XS','S','M','L','XL','XXL','XXXL','28','30','32','34','36','3-4Y','5-6Y','7-8Y','9-10Y'] as $size)
                        <div>
                            <input class="btn-check" type="checkbox" name="sizes[]" value="{{ $size }}" id="sz{{ $size }}"
                                   {{ in_array($size, old('sizes', $product->sizes ?? [])) ? 'checked' : '' }}>
                            <label class="btn btn-sm btn-outline-secondary" for="sz{{ $size }}" style="font-size:.8rem">{{ $size }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Colors</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(['black','white','grey','red','blue','pink','yellow','green','navy','beige','brown','purple','orange'] as $color)
                        <div>
                            <input class="btn-check" type="checkbox" name="colors[]" value="{{ $color }}" id="col{{ $color }}"
                                   {{ in_array($color, old('colors', $product->colors ?? [])) ? 'checked' : '' }}>
                            <label class="btn btn-sm btn-outline-secondary" for="col{{ $color }}" style="font-size:.8rem;text-transform:capitalize">{{ $color }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div style="background:#fff;border:1px solid var(--border);padding:24px;margin-bottom:16px">
                <h6 class="fw-bold mb-4">Category & Brand</h6>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Category *</label>
                    <select name="category_id" required class="form-select">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id',$product->category_id)==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Brand</label>
                    <select name="brand_id" class="form-select">
                        <option value="">No Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id',$product->brand_id)==$brand->id?'selected':'' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                           {{ old('is_active',$product->is_active)?'checked':'' }}>
                    <label class="form-check-label small" for="is_active">Active</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1"
                           {{ old('is_featured',$product->is_featured)?'checked':'' }}>
                    <label class="form-check-label small" for="is_featured">Featured</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_new_arrival" id="is_new_arrival" value="1"
                           {{ old('is_new_arrival',$product->is_new_arrival)?'checked':'' }}>
                    <label class="form-check-label small" for="is_new_arrival">New Arrival</label>
                </div>
            </div>

            <div style="background:#fff;border:1px solid var(--border);padding:24px;margin-bottom:16px">
                <h6 class="fw-bold mb-3">Thumbnail</h6>
                @if($product->thumbnail)
                <div style="width:100%;height:150px;overflow:hidden;margin-bottom:12px;background:#f5f5f5">
                    <img src="{{ asset('storage/'.$product->thumbnail) }}" style="width:100%;height:100%;object-fit:cover">
                </div>
                @endif
                <input type="file" name="thumbnail" accept="image/*" class="form-control">
                <div class="text-muted mt-1" style="font-size:.75rem">Leave blank to keep current image</div>
            </div>

            <div style="background:#fff;border:1px solid var(--border);padding:24px;margin-bottom:16px">
                <h6 class="fw-bold mb-3">Add More Images</h6>
                <input type="file" name="images[]" multiple accept="image/*" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3">
                <i class="bi bi-check-lg me-2"></i>Update Product
            </button>
        </div>
    </div>
</form>
@endsection
