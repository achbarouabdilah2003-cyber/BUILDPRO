<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BUILDPRO | Professional Construction Tools</title>
    
    <!-- CSS Links -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-dark: #0a192f;
            --accent-orange: #ff6b00;
            --light-gray: #f4f4f4;
            --transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #fff; }

        /* Header Styles */
        .top-bar { background: var(--primary-dark); color: white; font-size: 0.8rem; padding: 8px 0; }
        .navbar { background: white; box-shadow: 0 2px 15px rgba(0,0,0,0.08); padding: 12px 0; }
        .navbar-brand { font-weight: 800; font-size: 1.6rem; color: var(--primary-dark) !important; }
        .navbar-brand span { color: var(--accent-orange); }
        .nav-link { color: var(--primary-dark) !important; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; margin: 0 12px; transition: var(--transition); }
        .nav-link:hover { color: var(--accent-orange) !important; }

        /* User Icon Styling */
        .user-icon-wrapper {
            width: 40px; height: 40px; background: #f8f9fa; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            border: 1px solid #eee; transition: var(--transition);
        }
        .user-trigger:hover .user-icon-wrapper {
            background: var(--accent-orange); color: white; border-color: var(--accent-orange);
            transform: translateY(-2px);
        }

        /* Footer Styles */
        .footer-section { border-top: 5px solid var(--accent-orange); background-color: #1a1a1a; color: white; }
        .footer-section a { transition: 0.3s; }
        .footer-section a:hover { color: var(--accent-orange) !important; padding-left: 5px; }
        .social-icon {
            width: 35px; height: 35px; border: 1px solid #444;
            display: inline-flex; align-items: center; justify-content: center;
            color: white; text-decoration: none; border-radius: 5px; transition: 0.3s;
        }
        .social-icon:hover { background: var(--accent-orange); border-color: var(--accent-orange); }
        /* تصميم أيقونة السلة المطور */
.cart-wrapper {
    position: relative;
    padding: 8px;
    background: #f8f9fa;
    border-radius: 10px;
    transition: var(--transition);
    border: 1px solid #eee;
}
.cart-wrapper:hover {
    background: var(--accent-orange);
    border-color: var(--accent-orange);
}
.cart-wrapper:hover i { color: white !important; }
.cart-badge {
    top: -5px !important;
    right: -5px !important;
    font-size: 0.65rem !important;
    padding: 0.35em 0.65em !important;
    border: 2px solid white;
}

/* روابط الفوتر المتحركة */
.footer-link {
    color: #bbb !important;
    text-decoration: none;
    transition: 0.3s;
    font-size: 0.85rem;
    display: block;
    margin-bottom: 10px;
}
.footer-link:hover {
    color: var(--accent-orange) !important;
    transform: translateX(8px);
}

    </style>
</head>
<body>
<!-- TOP BAR -->
<div class="top-bar py-2" style="background: var(--primary-dark); color: white; font-size: 0.85rem;">
    <div class="container d-flex justify-content-between align-items-center">
        <div><i class="fa-solid fa-truck-fast me-2"></i> Free delivery on orders over 1000 DH</div>
        <div class="d-flex align-items-center">
            <i class="fa-solid fa-phone me-1"></i> +212 650 573 127
            <span class="mx-3 text-secondary">|</span>
            @guest
                <a href="{{ route('login') }}" class="text-white text-decoration-none fw-bold">Login / Register</a>
            @else
                <span class="fw-bold">Hello, {{ explode(' ', Auth::user()->fullname)[0] }}</span>
            @endguest
        </div>
    </div>
</div>

<!-- MAIN NAVBAR -->
<nav class="navbar navbar-expand-lg py-3 bg-white shadow-sm sticky-top">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand fw-bold fs-3" href="{{ url('/') }}" style="color: var(--primary-dark);">
            <img src="{{ asset('images/logo.png') }}" alt="" style="height: 40px;" class="me-2">BUILD<span style="color: var(--accent-orange);">PRO</span>
        </a>

        <!-- Menu Links -->
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link fw-bold px-3 text-uppercase" href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link fw-bold px-3 text-uppercase" href="{{ url('/shop') }}">Shop</a></li>
                <li class="nav-item"><a class="nav-link fw-bold px-3 text-uppercase" href="{{ url('/about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link fw-bold px-3 text-uppercase" href="{{ url('/contact') }}">Contact</a></li>
            </ul>
        </div>

        <!-- Search, User & Cart Icons -->
        <div class="d-flex align-items-center">
            <!-- Search Bar -->
            <form action="{{ url('/shop') }}" method="GET" class="me-4 d-none d-xl-block">
                <div class="input-group input-group-sm" style="width: 250px;">
                    <input type="text" name="search" class="form-control border-end-0 bg-light rounded-start-pill px-3" placeholder="Search tools...">
                    <button class="btn bg-light border border-start-0 rounded-end-pill px-3" type="submit">
                        <i class="fa fa-search text-muted"></i>
                    </button>
                </div>
            </form>

            <!-- User Icon & Dropdown -->
            <div class="dropdown me-4">
                <a href="#" class="d-flex align-items-center text-decoration-none text-dark" data-bs-toggle="dropdown">
                    <div class="icon-circle shadow-sm me-2">
                        <i class="fa-regular fa-user"></i>
                    </div>
                    <div class="d-none d-md-block" style="line-height: 1.1;">
                        <small class="text-muted d-block text-uppercase" style="font-size: 0.6rem;">Hello,</small>
                        <span class="fw-bold" style="font-size: 0.85rem;">@guest Login / Register @else {{ Auth::user()->fullname }} @endguest</span>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3" style="border-radius: 12px; min-width: 200px;">
                    @guest
                        <li class="p-3 text-center"><a href="{{ route('login') }}" class="btn btn-warning btn-sm w-100 fw-bold text-white" style="background: var(--accent-orange); border:none;">LOGIN</a></li>
                    @else
                        <li><a class="dropdown-item py-2" href="#"><i class="fa-solid fa-box me-2"></i> Orders</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>

            <!-- Shopping Cart -->
            <a href="{{ route('cart.index') }}" class="cart-wrapper text-decoration-none">
                <i class="fa-solid fa-cart-shopping fs-4 text-dark"></i>
                <span class="cart-badge badge rounded-pill bg-warning text-dark border border-white">
                    {{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}
                </span>
            </a>
        </div>
    </div>
</nav>

<style>
    .icon-circle {
        width: 38px; height: 38px;
        background: #f8f9fa;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        border: 1px solid #eee;
        transition: 0.3s;
    }
    .cart-wrapper { position: relative; }
    .cart-badge {
        position: absolute; top: -8px; right: -10px;
        font-size: 0.65rem; padding: 0.3em 0.6em;
    }
    .nav-link:hover { color: var(--accent-orange) !important; }
</style>

    <!-- Main Content Area -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer-section pt-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-4 text-white"><i class="fa-solid fa-trowel-bricks me-2" style="color: var(--accent-orange);"></i>BUILD<span style="color: var(--accent-orange);">PRO</span></h5>
                    <p class="small text-secondary">Providing Morocco with professional-grade construction tools and painting supplies. Quality you can build on.</p>
                    <div class="mt-4">
                        <a href="#" class="social-icon me-2"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="social-icon me-2"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="text-uppercase fw-bold mb-4 text-white">Navigation</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ url('/') }}" class="text-secondary text-decoration-none small">Home</a></li>
                        <li><a href="{{ url('/shop') }}" class="text-secondary text-decoration-none small">All Products</a></li>
                        <li><a href="{{ url('/about') }}" class="text-secondary text-decoration-none small">About Us</a></li>
                        <li><a href="{{ url('/contact') }}" class="text-secondary text-decoration-none small">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="text-uppercase fw-bold mb-4 text-white">Support</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-secondary text-decoration-none small">Privacy Policy</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none small">Terms of Service</a></li>
                        <li><a href="#" class="text-secondary text-decoration-none small">Returns & Refunds</a></li>
                    </ul>
                </div>
                <div class="col-lg-5 col-md-6">
                    <h6 class="text-uppercase fw-bold mb-4 text-white">Store Info</h6>
                    <div class="row text-secondary small">
                        <div class="col-6 mb-2"><i class="fa-solid fa-phone me-2 text-warning"></i> +212 650 573 127</div>
                        <div class="col-6 mb-2"><i class="fa-solid fa-clock me-2 text-warning"></i> Mon - Sat: 9-7</div>
                        <div class="col-12"><i class="fa-solid fa-envelope me-2 text-warning"></i> support@stor.ma</div>
                    </div>
                </div>
            </div>
            <div class="border-top border-secondary mt-5 py-4 text-center">
                <p class="small text-secondary mb-0">&copy; 2026 <strong>BUILDPRO</strong> (stor.ma). All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- JQuery -->
    <script src="https://jquery.com"></script>
</body>
</html>

