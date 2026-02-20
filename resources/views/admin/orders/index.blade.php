@extends('admin.layouts.app')
@section('title','Orders')
@section('page-title','Orders')

@section('content')
<div class="d-flex gap-2 mb-4 flex-wrap">
    <form method="GET" class="d-flex gap-2 flex-wrap flex-grow-1">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Order # or customer..."
               class="form-control" style="max-width:220px">
        <select name="status" class="form-select" style="width:auto">
            <option value="">All Status</option>
            @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary px-4">Filter</button>
        @if(request()->hasAny(['search','status']))
            <a href="{{ route('admin.orders.index') }}" class="btn" style="background:#f5f5f5;border:1px solid var(--border)">Clear</a>
        @endif
    </form>
</div>

<div class="admin-table">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Order #</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><span class="fw-semibold small font-monospace">{{ $order->order_number }}</span></td>
                    <td>
                        <div class="small fw-semibold">{{ $order->user->name }}</div>
                        <div class="text-muted" style="font-size:.75rem">{{ $order->user->email }}</div>
                    </td>
                    <td><span class="badge bg-secondary" style="border-radius:2px">{{ $order->items->count() }}</span></td>
                    <td class="fw-semibold">${{ number_format($order->total,2) }}</td>
                    <td>
                        <span class="badge {{ $order->payment_status==='paid'?'bg-success':($order->payment_status==='failed'?'bg-danger':'bg-warning text-dark') }}"
                              style="border-radius:2px;font-size:.7rem">{{ ucfirst($order->payment_status) }}</span>
                    </td>
                    <td>
                        <span class="badge status-{{ $order->status }}" style="font-size:.72rem;padding:4px 10px">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="small text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show',$order) }}" class="btn btn-sm px-3" style="background:#dbeafe;color:#1e40af;border:none;font-size:.78rem">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-receipt d-block fs-1 mb-2"></i>No orders found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="px-4 py-3 border-top">{{ $orders->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
