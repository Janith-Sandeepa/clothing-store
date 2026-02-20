@extends('layouts.app')
@section('title', 'My Orders — FashionStore')
@section('content')
<div class="container py-5">
    <h1 class="section-title mb-1">My Orders</h1>
    <div class="section-line"></div>

    @forelse($orders as $order)
    <div style="background:#fff;border:1px solid var(--border);margin-bottom:16px;padding:24px">
        <div class="row align-items-center g-3">
            <div class="col-md-3">
                <div class="small text-muted">ORDER</div>
                <div class="fw-semibold font-monospace">{{ $order->order_number }}</div>
                <div class="small text-muted">{{ $order->created_at->format('M d, Y') }}</div>
            </div>
            <div class="col-md-2">
                <div class="small text-muted">ITEMS</div>
                <div class="fw-semibold">{{ $order->items->count() }} item(s)</div>
            </div>
            <div class="col-md-2">
                <div class="small text-muted">TOTAL</div>
                <div class="fw-semibold">${{ number_format($order->total, 2) }}</div>
            </div>
            <div class="col-md-2">
                @php
                $colors = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger'];
                $color = $colors[$order->status] ?? 'secondary';
                @endphp
                <span class="badge bg-{{ $color }}" style="border-radius:2px;font-size:.8rem;padding:5px 10px">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div class="col-md-3 text-md-end">
                <a href="{{ route('orders.show', $order) }}" class="btn-primary-custom px-4 py-2" style="font-size:.85rem">
                    View Details
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-5">
        <i class="bi bi-box" style="font-size:4rem;color:#ddd"></i>
        <h4 class="mt-3 fw-normal">No orders yet</h4>
        <p class="text-muted">Start shopping to see your orders here.</p>
        <a href="{{ route('shop.index') }}" class="btn-primary-custom mt-2">Start Shopping</a>
    </div>
    @endforelse

    <div class="mt-4">{{ $orders->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
