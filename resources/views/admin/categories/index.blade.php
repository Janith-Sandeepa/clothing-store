@extends('admin.layouts.app')
@section('title','Categories')
@section('page-title','Categories')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div style="background:#fff;border:1px solid var(--border);padding:24px">
            <h6 class="fw-bold mb-4">Add Category</h6>
            <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Name *</label>
                    <input type="text" name="name" required class="form-control" placeholder="e.g. Women">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Description</label>
                    <textarea name="description" rows="2" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Image</label>
                    <input type="file" name="image" accept="image/*" class="form-control">
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                    <label class="form-check-label small" for="is_active">Active</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Add Category</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="admin-table">
            <div class="px-4 py-3 border-bottom">
                <h6 class="fw-bold mb-0">All Categories ({{ $categories->total() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr><th>#</th><th>Name</th><th>Products</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td class="fw-semibold small">{{ $category->name }}</td>
                            <td><span class="badge bg-secondary" style="border-radius:2px">{{ $category->products_count }}</span></td>
                            <td>
                                <span class="badge {{ $category->is_active?'bg-success':'bg-secondary' }}" style="border-radius:2px;font-size:.7rem">
                                    {{ $category->is_active?'Active':'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.categories.destroy',$category) }}"
                                      onsubmit="return confirm('Delete this category?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm px-2" style="background:#fee2e2;color:#991b1b;border:none;font-size:.78rem">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">No categories yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($categories->hasPages())
            <div class="px-4 py-3 border-top">{{ $categories->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
