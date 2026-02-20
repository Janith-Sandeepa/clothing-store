<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Admin') — FashionStore Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --sidebar:#1a1a2e; --accent:#e8b4b8; --accent-dark:#c9848a; --border:#ebebeb; }
        * { box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:#f8f9fa; margin:0; }

        .sidebar { position:fixed; top:0; left:0; width:240px; height:100vh; background:var(--sidebar); overflow-y:auto; z-index:1000; display:flex; flex-direction:column; }
        .sidebar-brand { padding:24px 20px; font-size:1.3rem; font-weight:700; color:#fff; border-bottom:1px solid rgba(255,255,255,.08); text-decoration:none; display:block; }
        .sidebar-brand span { color:var(--accent); }
        .sidebar-section { font-size:.65rem; font-weight:700; color:rgba(255,255,255,.3); letter-spacing:1.5px; padding:16px 20px 6px; text-transform:uppercase; }
        .sidebar-link { display:flex; align-items:center; gap:10px; color:rgba(255,255,255,.65); text-decoration:none; padding:10px 20px; font-size:.9rem; font-weight:500; transition:all .2s; border-left:3px solid transparent; }
        .sidebar-link:hover { background:rgba(255,255,255,.08); color:#fff; }
        .sidebar-link.active { background:rgba(232,180,184,.15); color:var(--accent); border-left-color:var(--accent); }
        .sidebar-link i { font-size:1rem; width:20px; }
        .sidebar-footer { margin-top:auto; padding:16px 20px; border-top:1px solid rgba(255,255,255,.08); }

        .main-content { margin-left:240px; min-height:100vh; }
        .topbar { background:#fff; border-bottom:1px solid var(--border); padding:14px 24px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:100; }
        .page-content { padding:24px; }

        .stat-card { background:#fff; border:1px solid var(--border); padding:24px; }
        .admin-table { background:#fff; border:1px solid var(--border); }
        .admin-table thead th { background:#f8f9fa; border-bottom:2px solid var(--border); font-size:.8rem; font-weight:700; letter-spacing:.5px; text-transform:uppercase; color:#555; padding:12px 16px; }
        .admin-table tbody td { padding:12px 16px; vertical-align:middle; border-bottom:1px solid var(--border); font-size:.9rem; }
        .admin-table tbody tr:hover { background:#fafafa; }
        .admin-table tbody tr:last-child td { border-bottom:none; }

        .form-control, .form-select { border-radius:0; border-color:var(--border); font-size:.9rem; }
        .form-control:focus, .form-select:focus { border-color:var(--accent-dark); box-shadow:0 0 0 .2rem rgba(201,132,138,.15); }
        .btn { border-radius:0; }
        .btn-primary { background:var(--sidebar); border-color:var(--sidebar); }
        .btn-primary:hover { background:#2d2b55; border-color:#2d2b55; }

        .status-pending    { background:#fef3c7; color:#92400e; }
        .status-processing { background:#dbeafe; color:#1e40af; }
        .status-shipped    { background:#ede9fe; color:#5b21b6; }
        .status-delivered  { background:#d1fae5; color:#065f46; }
        .status-cancelled  { background:#fee2e2; color:#991b1b; }

        @media(max-width:992px){
            .sidebar{ transform:translateX(-100%); transition:transform .3s; }
            .sidebar.open{ transform:translateX(0); }
            .main-content{ margin-left:0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="sidebar">
    <a class="sidebar-brand" href="{{ route('admin.dashboard') }}">
        Fashion<span>Store</span>
        <div style="font-size:.65rem;color:rgba(255,255,255,.3);font-weight:400;margin-top:2px">Admin Panel</div>
    </a>

    <div class="sidebar-section">Overview</div>
    <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
        <i class="bi bi-grid-3x3-gap"></i> Dashboard
    </a>

    <div class="sidebar-section">Catalog</div>
    <a class="sidebar-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
        <i class="bi bi-box-seam"></i> Products
    </a>
    <a class="sidebar-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
        <i class="bi bi-tag"></i> Categories
    </a>

    <div class="sidebar-section">Sales</div>
    <a class="sidebar-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
        <i class="bi bi-receipt"></i> Orders
        @php $pendingCount = \App\Models\Order::where('status','pending')->count(); @endphp
        @if($pendingCount > 0)
            <span class="badge ms-auto" style="background:var(--accent-dark);border-radius:2px">{{ $pendingCount }}</span>
        @endif
    </a>
    <a class="sidebar-link {{ request()->routeIs('admin.customers*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
        <i class="bi bi-people"></i> Customers
    </a>
    <a class="sidebar-link {{ request()->routeIs('admin.coupons*') ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}">
        <i class="bi bi-ticket-perforated"></i> Coupons
    </a>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2 mb-3">
            <div style="width:34px;height:34px;background:var(--accent);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--sidebar)">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div>
                <div style="color:#fff;font-size:.85rem;font-weight:600">{{ auth()->user()->name }}</div>
                <div style="color:rgba(255,255,255,.4);font-size:.75rem">Administrator</div>
            </div>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="sidebar-link px-0">
            <i class="bi bi-globe"></i> View Store
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link px-0 w-100 text-start border-0 bg-transparent" style="color:rgba(255,100,100,.7)">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</nav>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-link p-0 d-lg-none" onclick="document.querySelector('.sidebar').classList.toggle('open')">
                <i class="bi bi-list fs-4"></i>
            </button>
            <div>
                <h6 class="mb-0 fw-bold">@yield('page-title','Dashboard')</h6>
                <div class="text-muted" style="font-size:.75rem">@yield('page-subtitle', date('l, d F Y'))</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible mb-0 py-1 px-3 small" style="border-radius:0;border:none">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible mb-0 py-1 px-3 small" style="border-radius:0;border:none">
                {{ session('error') }}
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
            </div>
            @endif
        </div>
    </div>

    <div class="page-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
