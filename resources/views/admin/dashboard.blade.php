{{-- SAVE AS: resources/views/admin/dashboard.blade.php --}}
@extends('admin.layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('page-subtitle','Welcome back, '.auth()->user()->name)
@push('styles')<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>@endpush

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">TOTAL REVENUE</div>
                    <div style="font-size:1.8rem;font-weight:700">${{ number_format($stats['total_revenue'],2) }}</div>
                </div>
                <div style="width:50px;height:50px;background:#d1fae5;color:#065f46;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.3rem">
                    <i class="bi bi-currency-dollar"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">TOTAL ORDERS</div>
                    <div style="font-size:1.8rem;font-weight:700">{{ $stats['total_orders'] }}</div>
                    <div class="text-warning small">{{ $stats['pending_orders'] }} pending</div>
                </div>
                <div style="width:50px;height:50px;background:#dbeafe;color:#1e40af;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.3rem">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">PRODUCTS</div>
                    <div style="font-size:1.8rem;font-weight:700">{{ $stats['total_products'] }}</div>
                    <div class="text-danger small">{{ $stats['low_stock'] }} low stock</div>
                </div>
                <div style="width:50px;height:50px;background:#fef3c7;color:#92400e;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.3rem">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">CUSTOMERS</div>
                    <div style="font-size:1.8rem;font-weight:700">{{ $stats['total_customers'] }}</div>
                </div>
                <div style="width:50px;height:50px;background:#ede9fe;color:#5b21b6;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.3rem">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div style="background:#fff;border:1px solid var(--border);padding:24px">
            <h6 class="fw-bold mb-4">Monthly Revenue — {{ date('Y') }}</h6>
            <canvas id="revenueChart" height="100"></canvas>
        </div>
    </div>
    <div class="col-xl-4">
        <div style="background:#fff;border:1px solid var(--border);padding:24px">
            <h6 class="fw-bold mb-4">Top Products</h6>
            @foreach($topProducts as $product)
            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                <div style="width:44px;height:56px;background:#f5f5f5;overflow:hidden;flex-shrink:0">
                    @if($product->thumbnail)
                    <img src="{{ asset('storage/'.$product->thumbnail) }}" style="width:100%;height:100%;object-fit:cover">
                    @endif
                </div>
                <div class="flex-grow-1 overflow-hidden">
                    <div class="small fw-semibold text-truncate">{{ $product->name }}</div>
                    <div class="text-muted" style="font-size:.75rem">{{ $product->order_items_count }} orders</div>
                </div>
                <div class="fw-bold small">${{ number_format($product->price,2) }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="col-12">
        <div class="admin-table">
            <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                <h6 class="fw-bold mb-0">Recent Orders</h6>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm" style="background:#f5f5f5;font-size:.8rem">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Order #</th><th>Customer</th><th>Date</th>
                            <th>Total</th><th>Payment</th><th>Status</th><th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                        <tr>
                            <td><span class="fw-semibold small">{{ $order->order_number }}</span></td>
                            <td>{{ $order->user->name }}</td>
                            <td class="small text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="fw-semibold">${{ number_format($order->total,2) }}</td>
                            <td>
                                <span class="badge {{ $order->payment_status==='paid'?'bg-success':'bg-warning text-dark' }}" style="border-radius:2px;font-size:.7rem">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge status-{{ $order->status }}" style="font-size:.72rem;padding:4px 8px">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show',$order) }}" class="btn btn-sm px-3" style="background:#dbeafe;color:#1e40af;border:none;font-size:.78rem">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
new Chart(document.getElementById('revenueChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [{ label:'Revenue ($)', data: {!! json_encode(array_values($monthlyRevenue)) !!},
            backgroundColor:'rgba(232,180,184,.4)', borderColor:'#c9848a', borderWidth:2, borderRadius:0 }]
    },
    options: { responsive:true, plugins:{legend:{display:false}},
        scales:{ y:{beginAtZero:true,grid:{color:'#f0f0f0'},ticks:{callback:v=>'$'+v}}, x:{grid:{display:false}} } }
});
</script>
@endpush
@endsection
