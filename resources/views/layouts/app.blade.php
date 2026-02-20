<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FashionStore')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary:    #1a1a2e;
            --accent:     #e8b4b8;
            --accent-dark:#c9848a;
            --light-bg:   #faf9f7;
            --text-muted: #888;
            --border:     #ebebeb;
        }
        * { box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--light-bg); color: #1a1a2e; margin:0; }
        h1,h2,h3 { font-family: 'Playfair Display', serif; }

        /* NAVBAR */
        .navbar-main { background:#fff; border-bottom:1px solid var(--border); padding:12px 0; position:sticky; top:0; z-index:1000; }
        .navbar-brand { font-family:'Playfair Display',serif; font-size:1.6rem; font-weight:700; color:var(--primary) !important; text-decoration:none; }
        .nav-link { color:var(--primary) !important; font-weight:500; font-size:.9rem; padding:6px 14px !important; transition:color .2s; }
        .nav-link:hover { color:var(--accent-dark) !important; }
        .nav-icon-btn { background:none; border:none; color:var(--primary); font-size:1.2rem; position:relative; padding:6px 10px; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; }
        .nav-icon-btn:hover { color:var(--accent-dark); }
        .cart-badge { position:absolute; top:0; right:0; background:var(--accent-dark); color:#fff; border-radius:50%; font-size:.6rem; width:16px; height:16px; display:flex; align-items:center; justify-content:center; font-weight:700; }

        /* HERO */
        .hero { background:linear-gradient(135deg,#1a1a2e 0%,#2d2b55 50%,#1a1a2e 100%); min-height:88vh; display:flex; align-items:center; position:relative; overflow:hidden; }
        .hero::before { content:''; position:absolute; top:-50%; right:-20%; width:600px; height:600px; background:radial-gradient(circle,rgba(232,180,184,.2) 0%,transparent 70%); border-radius:50%; }
        .hero-title { font-family:'Playfair Display',serif; font-size:clamp(2.5rem,6vw,5rem); color:#fff; line-height:1.1; margin-bottom:1.5rem; }
        .hero-title span { color:var(--accent); }
        .hero-subtitle { color:rgba(255,255,255,.7); font-size:1.1rem; margin-bottom:2rem; font-weight:300; }

        /* BUTTONS */
        .btn-primary-custom { background:var(--accent); color:var(--primary); border:none; padding:14px 36px; font-weight:600; font-size:.9rem; letter-spacing:1px; text-transform:uppercase; border-radius:0; transition:all .3s; text-decoration:none; display:inline-block; }
        .btn-primary-custom:hover { background:var(--accent-dark); color:#fff; transform:translateY(-2px); }
        .btn-outline-custom { background:transparent; color:#fff; border:1px solid rgba(255,255,255,.4); padding:14px 36px; font-weight:500; font-size:.9rem; letter-spacing:1px; text-transform:uppercase; border-radius:0; transition:all .3s; text-decoration:none; display:inline-block; }
        .btn-outline-custom:hover { background:rgba(255,255,255,.1); color:#fff; }

        /* SECTIONS */
        .section-title { font-family:'Playfair Display',serif; font-size:2rem; color:var(--primary); margin-bottom:4px; }
        .section-line { width:50px; height:2px; background:var(--accent-dark); margin-bottom:24px; }
        .text-accent { color:var(--accent-dark) !important; }

        /* PRODUCT CARD */
        .product-card { background:#fff; border:none; transition:transform .3s,box-shadow .3s; }
        .product-card:hover { transform:translateY(-6px); box-shadow:0 20px 40px rgba(0,0,0,.08) !important; }
        .product-card .img-wrap { position:relative; overflow:hidden; background:#f5f5f5; aspect-ratio:3/4; }
        .product-card img { width:100%; height:100%; object-fit:cover; transition:transform .5s; }
        .product-card:hover img { transform:scale(1.05); }
        .overlay-actions { position:absolute; bottom:-60px; left:0; right:0; background:var(--primary); display:flex; transition:bottom .3s; }
        .product-card:hover .overlay-actions { bottom:0; }
        .overlay-btn { flex:1; background:none; border:none; color:#fff; padding:12px; font-size:.8rem; letter-spacing:.5px; font-weight:500; cursor:pointer; transition:background .2s; }
        .overlay-btn:hover { background:var(--accent-dark); }
        .overlay-btn:not(:last-child) { border-right:1px solid rgba(255,255,255,.1); }
        .badge-sale { position:absolute; top:12px; left:12px; background:var(--accent-dark); color:#fff; font-size:.7rem; font-weight:700; padding:4px 10px; letter-spacing:1px; }
        .badge-new { position:absolute; top:12px; left:12px; background:var(--primary); color:#fff; font-size:.7rem; font-weight:700; padding:4px 10px; letter-spacing:1px; }
        .product-name { font-size:.95rem; font-weight:500; color:var(--primary); margin:12px 0 4px; }
        .product-price-old { color:var(--text-muted); text-decoration:line-through; font-size:.85rem; }
        .product-price-new { color:var(--accent-dark); font-weight:700; font-size:1rem; }
        .product-price-regular { color:var(--primary); font-weight:700; font-size:1rem; }

        /* CATEGORY CARD */
        .category-card { position:relative; overflow:hidden; aspect-ratio:1; cursor:pointer; display:block; text-decoration:none; }
        .category-card img { width:100%; height:100%; object-fit:cover; transition:transform .5s; }
        .category-card:hover img { transform:scale(1.08); }
        .cat-overlay { position:absolute; inset:0; background:linear-gradient(to top,rgba(26,26,46,.8) 0%,transparent 60%); display:flex; align-items:flex-end; padding:20px; }
        .cat-name { font-family:'Playfair Display',serif; color:#fff; font-size:1.3rem; font-weight:600; }

        /* FOOTER */
        footer { background:var(--primary); color:rgba(255,255,255,.7); padding:60px 0 30px; margin-top:80px; }
        footer h5 { font-family:'Playfair Display',serif; color:#fff; margin-bottom:20px; font-size:1rem; letter-spacing:1px; }
        footer a { color:rgba(255,255,255,.6); text-decoration:none; font-size:.9rem; display:block; margin-bottom:8px; transition:color .2s; }
        footer a:hover { color:var(--accent); }
        .footer-brand { font-family:'Playfair Display',serif; font-size:1.8rem; color:#fff; margin-bottom:12px; }
        .footer-bottom { border-top:1px solid rgba(255,255,255,.1); margin-top:40px; padding-top:20px; font-size:.85rem; }

        .alert { border-radius:0; border:none; }
    </style>
    @stack('styles')
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar-main navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            Fashion<span style="color:var(--accent-dark)">Store</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item"><a class="nav-link" href="{{ route('shop.index') }}">All</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('shop.index', ['category'=>'women']) }}">Women</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('shop.index', ['category'=>'men']) }}">Men</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('shop.index', ['category'=>'kids']) }}">Kids</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('shop.index', ['sale'=>1]) }}" style="color:var(--accent-dark) !important">Sale</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('shop.index', ['category'=>'new-in']) }}">New In</a></li>
            </ul>

            <div class="d-flex align-items-center gap-1">
                <form action="{{ route('shop.index') }}" method="GET" class="d-flex me-2">
                    <input type="text" name="search" placeholder="Search..." class="form-control form-control-sm border-0"
                           style="background:#f5f5f5;width:160px;border-radius:0" value="{{ request('search') }}">
                </form>

                @auth
                <a href="{{ route('wishlist.index') }}" class="nav-icon-btn">
                    <i class="bi bi-heart"></i>
                </a>
                @endauth

                <a href="{{ route('cart.index') }}" class="nav-icon-btn">
                    <i class="bi bi-bag"></i>
                    @php $cartCount = count(session('cart', [])); @endphp
                    @if($cartCount > 0)
                        <span class="cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>

                @auth
                <div class="dropdown">
                    <button class="nav-icon-btn dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow" style="border-radius:0;min-width:180px">
                        <li><span class="dropdown-item-text small text-muted fw-semibold">{{ auth()->user()->name }}</span></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        @if(auth()->user()->isAdmin())
                        <li><a class="dropdown-item small" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-check me-2"></i>Admin Panel</a></li>
                        @endif
                        <li><a class="dropdown-item small" href="{{ route('orders.index') }}"><i class="bi bi-box me-2"></i>My Orders</a></li>
                        <li><a class="dropdown-item small" href="{{ route('wishlist.index') }}"><i class="bi bi-heart me-2"></i>Wishlist</a></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item small text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @else
                <a href="{{ route('login') }}" class="nav-icon-btn"><i class="bi bi-person"></i></a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- ALERTS -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-0 py-2 text-center small rounded-0">
    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-0 py-2 text-center small rounded-0">
    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
</div>
@endif

@yield('content')

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-brand">Fashion<span style="color:var(--accent)">Store</span></div>
                <p class="small">Curated fashion for the modern wardrobe.</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="d-inline fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="d-inline fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="d-inline fs-5"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <h5>SHOP</h5>
                <a href="{{ route('shop.index', ['category'=>'women']) }}">Women</a>
                <a href="{{ route('shop.index', ['category'=>'men']) }}">Men</a>
                <a href="{{ route('shop.index', ['category'=>'kids']) }}">Kids</a>
                <a href="{{ route('shop.index', ['sale'=>1]) }}">Sale</a>
            </div>
            <div class="col-lg-2 col-6">
                <h5>HELP</h5>
                <a href="#">FAQ</a>
                <a href="#">Shipping</a>
                <a href="#">Returns</a>
                <a href="#">Contact Us</a>
            </div>
            <div class="col-lg-4">
                <h5>NEWSLETTER</h5>
                <p class="small">Get 10% off your first order.</p>
                <div class="d-flex gap-2 mt-2">
                    <input type="email" class="form-control border-0 rounded-0" placeholder="Your email"
                           style="background:rgba(255,255,255,.1);color:#fff">
                    <button class="btn-primary-custom px-4" style="white-space:nowrap">Join</button>
                </div>
            </div>
        </div>
        <div class="footer-bottom d-flex justify-content-between flex-wrap gap-2">
            <span>© {{ date('Y') }} FashionStore. All rights reserved.</span>
            <span><i class="bi bi-shield-check me-1"></i>Secure Payment</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
