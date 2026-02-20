@extends('layouts.app')
@section('title', 'Order '.$order->order_number)
@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="section-title mb-1">Order Details</h1>
            <div class="section-line mb-0"></div>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary" style="border-radius:0">
            <i class="bi bi-arrow-left me-1"></i>Back to Orders
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div style="background:#fff;border:1px solid var(--border)">
                <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">{{ $order->order_number }}</h6>
                    @php
                    $colors=['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger'];
                    @endphp
                    <span class="badge bg-{{ $colors[$order->status]??'secondary' }}" style="border-radius:2px;font-size:.85rem;padding:6px 12px">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead style="background:#f8f9fa">
                            <tr>
                                <th class="px-4 py-3 small fw-bold">Product</th>
                                <th class="py-3 small fw-bold">Details</th>
                                <th class="py-3 small fw-bold">Price</th>
                                <th class="py-3 small fw-bold">Qty</th>
                                <th class="py-3 pe-4 small fw-bold text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <div style="width:48px;height:60px;background:#f5f5f5;overflow:hidden">
                                        @if($item->product && $item->product->thumbnail)
                                        <img src="{{ asset('storage/'.$item->product->thumbnail) }}"
                                             style="width:100%;height:100%;object-fit:cover">
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold small">{{ $item->product_name }}</div>
                                    <div class="text-muted small">
                                        @if($item->size) Size: {{ $item->size }} @endif
                                        @if($item->color) / {{ ucfirst($item->color) }} @endif
                                    </div>
                                </td>
                                <td class="py-3 small">${{ number_format($item->price, 2) }}</td>
                                <td class="py-3 small">× {{ $item->quantity }}</td>
                                <td class="py-3 pe-4 text-end fw-semibold">${{ number_format($item->total, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3 border-top">
                    <div class="d-flex justify-content-end">
                        <div style="min-width:220px">
                            <div class="d-flex justify-content-between small mb-2"><span>Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                            @if($order->discount > 0)
                            <div class="d-flex justify-content-between small mb-2 text-success"><span>Discount</span><span>-${{ number_format($order->discount, 2) }}</span></div>
                            @endif
                            <div class="d-flex justify-content-between small mb-2"><span>Shipping</span><span>{{ $order->shipping==0?'FREE':'$'.number_format($order->shipping,2) }}</span></div>
                            <div class="d-flex justify-content-between small mb-3"><span>Tax</span><span>${{ number_format($order->tax, 2) }}</span></div>
                            <div class="d-flex justify-content-between fw-bold border-top pt-2"><span>TOTAL</span><span>${{ number_format($order->total, 2) }}</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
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
                        <span class="badge {{ $order->payment_status==='paid'?'bg-success':'bg-warning text-dark' }}"
                              style="border-radius:2px">{{ ucfirst($order->payment_status) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
