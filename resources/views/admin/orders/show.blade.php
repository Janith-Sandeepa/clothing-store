@extends('admin.layouts.app')
@section('title','Order '.$order->order_number)
@section('page-title','Order Details')
@section('page-subtitle',$order->order_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <a href="{{ route('admin.orders.index') }}" class="btn" style="background:#f5f5f5;border:1px solid var(--border)">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
    <form method="POST" action="{{ route('admin.orders.status',$order) }}" class="d-flex gap-2">
        @csrf @method('PATCH')
        <select name="status" class="form-select form-select-sm" style="width:auto">
            @foreach(['pending','processing','shipped','delivered','cancelled','refunded'] as $s)
                <option value="{{ $s }}" {{ $order->status==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-primary px-4">Update Status</button>
    </form>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div style="background:#fff;border:1px solid var(--border)">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between">
                <h6 class="fw-bold mb-0">Order Items</h6>
                <span class="badge status-{{ $order->status }}" style="font-size:.8rem;padding:5px 10px">{{ ucfirst($order->status) }}</span>
            </div>
            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead><tr><th>Product</th><th>Details</th><th>Price</th><th>Qty</th><th class="text-end pe-4">Total</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div style="width:48px;height:60px;background:#f5f5f5;overflow:hidden">
                                    @if($item->product && $item->product->thumbnail)
                                    <img src="{{ asset('storage/'.$item->product->thumbnail) }}" style="width:100%;height:100%;object-fit:cover">
                                    @endif
                                </div>
                            </td>
                            <td><div class="fw-semibold small">{{ $item->product_name }}</div>
                                <div class="text-muted small">@if($item->size){{ $item->size }}@endif @if($item->color)/ {{ ucfirst($item->color) }}@endif</div></td>
                            <td class="small">${{ number_format($item->price,2) }}</td>
                            <td><span class="badge bg-secondary" style="border-radius:2px">×{{ $item->quantity }}</span></td>
                            <td class="text-end pe-4 fw-semibold">${{ number_format($item->total,2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-top">
                <div class="d-flex justify-content-end">
                    <div style="min-width:220px">
                        <div class="d-flex justify-content-between small mb-2"><span>Subtotal</span><span>${{ number_format($order->subtotal,2) }}</span></div>
                        @if($order->discount>0)<div class="d-flex justify-content-between small mb-2 text-success"><span>Discount</span><span>-${{ number_format($order->discount,2) }}</span></div>@endif
                        <div class="d-flex justify-content-between small mb-2"><span>Shipping</span><span>{{ $order->shipping==0?'FREE':'$'.number_format($order->shipping,2) }}</span></div>
                        <div class="d-flex justify-content-between small mb-3"><span>Tax</span><span>${{ number_format($order->tax,2) }}</span></div>
                        <div class="d-flex justify-content-between fw-bold border-top pt-2"><span>TOTAL</span><span>${{ number_format($order->total,2) }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div style="background:#fff;border:1px solid var(--border);padding:20px;margin-bottom:16px">
            <h6 class="fw-bold mb-3">Customer</h6>
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:40px;height:40px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#1a1a2e">
                    {{ substr($order->user->name,0,1) }}
                </div>
                <div>
                    <div class="fw-semibold small">{{ $order->user->name }}</div>
                    <div class="text-muted" style="font-size:.75rem">{{ $order->user->email }}</div>
                </div>
            </div>
        </div>

        <div style="background:#fff;border:1px solid var(--border);padding:20px;margin-bottom:16px">
            <h6 class="fw-bold mb-3">Shipping Address</h6>
            <address class="small mb-0 text-muted lh-lg">
                <strong class="text-dark">{{ $order->shipping_name }}</strong><br>
                {{ $order->shipping_address }}<br>
                {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}<br>
                {{ $order->shipping_country }}<br>
                <i class="bi bi-telephone me-1"></i>{{ $order->shipping_phone }}
            </address>
        </div>

        <div style="background:#fff;border:1px solid var(--border);padding:20px">
            <h6 class="fw-bold mb-3">Payment</h6>
            <div class="small">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Method</span>
                    <span class="text-capitalize fw-semibold">{{ $order->payment_method ?? 'N/A' }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Status</span>
                    <span class="badge {{ $order->payment_status==='paid'?'bg-success':'bg-warning text-dark' }}" style="border-radius:2px">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
