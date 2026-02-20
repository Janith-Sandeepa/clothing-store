@extends('admin.layouts.app')
@section('title','Customers')
@section('page-title','Customers')

@section('content')
<div class="mb-4">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..."
               class="form-control" style="max-width:300px">
        <button type="submit" class="btn btn-primary px-4">Search</button>
        @if(request('search'))
            <a href="{{ route('admin.customers.index') }}" class="btn" style="background:#f5f5f5;border:1px solid var(--border)">Clear</a>
        @endif
    </form>
</div>

<div class="admin-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>#</th><th>Customer</th><th>Email</th><th>Orders</th><th>Joined</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td>{{ $customer->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#1a1a2e;flex-shrink:0">
                                {{ substr($customer->name,0,1) }}
                            </div>
                            <span class="fw-semibold small">{{ $customer->name }}</span>
                        </div>
                    </td>
                    <td class="small text-muted">{{ $customer->email }}</td>
                    <td><span class="badge bg-secondary" style="border-radius:2px">{{ $customer->orders_count }}</span></td>
                    <td class="small text-muted">{{ $customer->created_at->format('M d, Y') }}</td>
                    <td>
                        <span class="badge {{ $customer->is_active?'bg-success':'bg-danger' }}" style="border-radius:2px;font-size:.7rem">
                            {{ $customer->is_active?'Active':'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.customers.show',$customer) }}" class="btn btn-sm px-3" style="background:#dbeafe;color:#1e40af;border:none;font-size:.78rem">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($customers->hasPages())
    <div class="px-4 py-3 border-top">{{ $customers->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
