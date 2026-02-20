@extends('admin.layouts.app')
@section('title','Add Product')
@section('page-title','Add New Product')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.products.index') }}" class="btn" style="background:#f5f5f5;border:1px solid var(--border)">
        <i class="bi bi-arrow-left me-1"></i>Back to Products
    </a>
</div>

<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <!-- LEFT -->
        <div class="col-xl-8">
            <div style="background:#fff;border:1px solid var(--border);padding:24px;margin-bottom:16px">
                <h6 class="fw-bold mb-4">Basic Information</h6>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="form-control @error('name')is-invalid@enderror">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Short Description</label>
                    <input type="text" name="short_description" value="{{ old('short_description') }}" class="form-control" maxlength="500">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Full Description</label>
                    <textarea name="description" rows="5" class="form-control">{{ old('description') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" class="form-control">
                </div>
            </div>

            <div style="background:#fff;border:1px solid var(--border);padding:24px;margin-bottom:16px">
                <h6 class="fw-bold mb-4">Pricing & Inventory</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Regular Price ($) *</label>
                        <input type="number" name="price" value="{{ old('price') }}" required step="0.01" min="0"
                               class="form-control @error('price')is-invalid@enderror">
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Sale Price ($)</label>
                        <input type="number" name="sale_price" value="{{ old('sale_price') }}" step="0.01" min="0" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Stock *</label>
                        <input type="number" name="stock" value="{{ old('stock',0) }}" required min="0"
                               class="form-control @error('stock')is-invalid@enderror">
                        @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div style="background:#fff;border:1px solid var(--border);padding:24px">
                <h6 class="fw-bold mb-4">Sizes & Colors</h6>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Available Sizes</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(['XS','S','M','L','XL','XXL','XXXL','28','30','32','34','36','3-4Y','5-6Y','7-8Y','9-10Y'] as $size)
                        <div>
                            <input class="btn-check" type="checkbox" name="sizes[]" value="{{ $size }}" id="sz{{ $size }}"
                                   {{ in_array($size, old('sizes',[])) ? 'checked' : '' }}>
                            <label class="btn btn-sm btn-outline-secondary" for="sz{{ $size }}" style="font-size:.8rem">{{ $size }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Available Colors</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(['black','white','grey','red','blue','pink','yellow','green','navy','beige','brown','purple','orange'] as $color)
                        <div>
                            <input class="btn-check" type="checkbox" name="colors[]" value="{{ $color }}" id="col{{ $color }}"
                                   {{ in_array($color, old('colors',[])) ? 'checked' : '' }}>
                            <label class="btn btn-sm btn-outline-secondary" for="col{{ $color }}" style="font-size:.8rem;text-transform:capitalize">{{ $color }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="col-xl-4">
            <div style="background:#fff;border:1px solid var(--border);padding:24px;margin-bottom:16px">
                <h6 class="fw-bold mb-4">Category & Brand</h6>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Category *</label>
                    <select name="category_id" required class="form-select @error('category_id')is-invalid@enderror">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Brand</label>
                    <select name="brand_id" class="form-select">
                        <option value="">No Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id')==$brand->id?'selected':'' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active',1)?'checked':'' }}>
                    <label class="form-check-label small" for="is_active">Active (visible in store)</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured')?'checked':'' }}>
                    <label class="form-check-label small" for="is_featured">Featured Product</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_new_arrival" id="is_new_arrival" value="1" {{ old('is_new_arrival')?'checked':'' }}>
                    <label class="form-check-label small" for="is_new_arrival">New Arrival</label>
                </div>
            </div>

            <div style="background:#fff;border:1px solid var(--border);padding:24px;margin-bottom:16px">
                <h6 class="fw-bold mb-4">Thumbnail Image *</h6>
                <div id="thumbPreview" style="width:100%;height:180px;background:#f5f5f5;display:flex;align-items:center;justify-content:center;margin-bottom:12px;overflow:hidden">
                    <i class="bi bi-image text-muted fs-1"></i>
                </div>
                <input type="file" name="thumbnail" accept="image/*" required class="form-control @error('thumbnail')is-invalid@enderror"
                       onchange="previewImg(this,'thumbPreview')">
                <div class="text-muted mt-1" style="font-size:.75rem">JPG, PNG, WebP — max 3MB</div>
                @error('thumbnail')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div style="background:#fff;border:1px solid var(--border);padding:24px;margin-bottom:16px">
                <h6 class="fw-bold mb-3">Gallery Images <span class="text-muted fw-normal small">(optional)</span></h6>
                <input type="file" name="images[]" multiple accept="image/*" class="form-control"
                       onchange="previewGallery(this)">
                <div id="galleryPrev" class="d-flex flex-wrap gap-2 mt-3"></div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3">
                <i class="bi bi-check-lg me-2"></i>Create Product
            </button>
        </div>
    </div>
</form>

@push('scripts')
<script>
function previewImg(input, id) {
    const file = input.files[0];
    if (!file) return;
    const r = new FileReader();
    r.onload = e => {
        const el = document.getElementById(id);
        el.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover">`;
    };
    r.readAsDataURL(file);
}
function previewGallery(input) {
    const c = document.getElementById('galleryPrev');
    c.innerHTML = '';
    Array.from(input.files).forEach(file => {
        const r = new FileReader();
        r.onload = e => {
            const d = document.createElement('div');
            d.style.cssText = 'width:70px;height:90px;overflow:hidden;background:#f5f5f5';
            d.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover">`;
            c.appendChild(d);
        };
        r.readAsDataURL(file);
    });
}
</script>
@endpush
@endsection
