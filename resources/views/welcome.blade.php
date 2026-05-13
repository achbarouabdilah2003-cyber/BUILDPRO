@extends('layouts.app')

@section('content')
<style>
    /* 1. Hero Section - تصميم أنيق ومركّز */
    .hero-section {
        height: 500px;
        background: linear-gradient(rgba(10, 25, 47, 0.7), rgba(10, 25, 47, 0.7)), 
                    url('https://ftcdn.net');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        color: white;
    }

    /* 2. Trust Bar - شريط المميزات */
    .trust-bar {
        margin-top: -50px;
        position: relative;
        z-index: 10;
    }
    .feature-box {
        border-right: 1px solid #eee;
        padding: 25px;
        background: #fff;
        transition: 0.3s;
    }
    .feature-box:last-child { border-right: none; }
    .feature-box:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    .feature-box i { color: var(--accent-orange); font-size: 1.8rem; }

    /* 3. Global Card Style - الزووم والتأثيرات */
    .img-wrapper {
        overflow: hidden;
        position: relative;
    }
    .img-wrapper img {
        transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .card:hover .img-wrapper img {
        transform: scale(1.1);
    }

    /* 4. Category Card - التصميم الأصلي */
    .category-card {
        border: 1px solid #eee;
        border-radius: 0;
        transition: 0.3s;
    }
    .category-card:hover {
        border-color: var(--accent-orange);
    }
    .btn-build {
        background: var(--primary-dark);
        color: white;
        border-radius: 0;
        padding: 12px;
        font-weight: 600;
        text-transform: uppercase;
        border: none;
        transition: 0.3s;
    }
    .btn-build:hover { background: var(--accent-orange); color: white; }

    /* 5. Best Sellers - المنتجات الأكثر مبيعاً */
    .product-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .price-tag {
        color: var(--accent-orange);
        font-weight: 800;
        font-size: 1.1rem;
    }
</style>

{{-- 1. Hero Section --}}
<section class="hero-section">
    <div class="container">
        <div class="col-lg-7">
            <h1 class="display-3 fw-bold mb-3 animate__animated animate__fadeInLeft">
                Master Your <span style="color: var(--accent-orange);">Build</span>
            </h1>
            <p class="lead mb-4 fs-4">Top-tier tools for painting, tiling, and construction. Designed for Morocco's professional contractors.</p>
            <a href="{{ url('/shop') }}" class="btn btn-warning btn-lg px-5 py-3 fw-bold border-0 shadow-lg" style="background: var(--accent-orange);">EXPLORE GEAR</a>
        </div>
    </div>
</section>

{{-- 2. Trust Bar --}}
<div class="container trust-bar">
    <div class="row g-0 shadow-sm rounded-4 overflow-hidden border">
        <div class="col-md-3 feature-box text-center">
            <i class="fa-solid fa-truck-fast mb-2"></i>
            <h6 class="fw-bold mb-1">Fast Delivery</h6>
            <small class="text-muted">Across all Morocco</small>
        </div>
        <div class="col-md-3 feature-box text-center">
            <i class="fa-solid fa-shield-check mb-2"></i>
            <h6 class="fw-bold mb-1">Secure Payment</h6>
            <small class="text-muted">Cash on Delivery</small>
        </div>
        <div class="col-md-3 feature-box text-center">
            <i class="fa-solid fa-award mb-2"></i>
            <h6 class="fw-bold mb-1">Original Quality</h6>
            <small class="text-muted">Professional Brands</small>
        </div>
        <div class="col-md-3 feature-box text-center">
            <i class="fa-solid fa-headset mb-2"></i>
            <h6 class="fw-bold mb-1">Expert Support</h6>
            <small class="text-muted">Technical Assistance</small>
        </div>
    </div>
</div>

{{-- 3. Categories Section --}}
<section class="container my-5 py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-uppercase" style="color: var(--primary-dark);">Shop By <span style="color: var(--accent-orange);">Category</span></h2>
        <div style="width: 50px; height: 3px; background: var(--accent-orange); margin: 10px auto;"></div>
    </div>

    <div class="row g-4 justify-content-center">
        @forelse($categories as $cat)
            <div class="col-lg-4 col-md-6">
                <div class="card category-card h-100 shadow-sm">
                    <div class="img-wrapper" style="height: 250px;">
                        <img src="{{ $cat->image }}" class="w-100 h-100 object-fit-cover" alt="{{ $cat->name }}">
                    </div>
                    <div class="card-body text-center p-4">
                        <h5 class="fw-bold text-uppercase mb-3" style="font-size: 1rem;">{{ $cat->name }}</h5>
                        <a href="{{ url('/category/' . $cat->id) }}" class="btn btn-build w-100 d-block text-decoration-none">Browse Gear</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-4">
                <p class="text-muted">No categories available.</p>
            </div>
        @endforelse
    </div>
</section>

{{-- 4. Best Sellers Section --}}
<section class="bg-light py-5">
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="fw-bold text-uppercase mb-0">Best <span style="color: var(--accent-orange);">Sellers</span></h2>
                <p class="text-muted mt-2 mb-0">The most trusted tools by professional tradesmen.</p>
            </div>
            <a href="{{ url('/shop') }}" class="text-dark fw-bold text-decoration-none">View All Products <i class="fa-solid fa-arrow-right ms-1 small"></i></a>
        </div>

        <div class="row g-4">
            {{-- جلب 4 منتجات حقيقية من القاعدة --}}
            @foreach(\App\Models\Product::take(4)->get() as $product)
            <div class="col-lg-3 col-md-4 col-6">
                <div class="card h-100 product-card shadow-sm">
                    <div class="img-wrapper p-3" style="height: 200px;">
                        <img src="{{ $product->image }}" class="w-100 h-100 object-fit-contain" alt="{{ $product->product_name }}">
                    </div>
                    <div class="card-body text-center d-flex flex-column">
                        <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">{{ $product->product_name }}</h6>
                        <p class="price-tag mb-3">{{ number_format($product->price, 2) }} DH</p>
                        <div class="mt-auto">
                            <button class="btn btn-outline-dark btn-sm w-100 rounded-pill py-2 fw-bold">View Details</button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. Why Choose Us Section --}}
<section class="container py-5 my-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <h2 class="fw-bold mb-4">Why Professionals Trust <br> <span style="color: var(--accent-orange);">BUILDPRO</span>?</h2>
            <div class="d-flex mb-4">
                <div class="me-3 p-2 bg-light rounded-3 text-warning"><i class="fa-solid fa-circle-check fs-4"></i></div>
                <div>
                    <h6 class="fw-bold mb-1">Hand-Picked Inventory</h6>
                    <p class="small text-muted mb-0">We only stock gear that meets rigorous on-site testing standards.</p>
                </div>
            </div>
            <div class="d-flex mb-4">
                <div class="me-3 p-2 bg-light rounded-3 text-warning"><i class="fa-solid fa-circle-check fs-4"></i></div>
                <div>
                    <h6 class="fw-bold mb-1">Expert Technical Advice</h6>
                    <p class="small text-muted mb-0">Our team has actual construction experience to help you choose right.</p>
                </div>
            </div>
            <div class="d-flex">
                <div class="me-3 p-2 bg-light rounded-3 text-warning"><i class="fa-solid fa-circle-check fs-4"></i></div>
                <div>
                    <h6 class="fw-bold mb-1">Local Support</h6>
                    <p class="small text-muted mb-0">Based in Ait Melloul, we understand the Moroccan market needs.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <img src="https://unsplash.com" class="img-fluid rounded-5 shadow-lg" alt="Construction Experts">
        </div>
    </div>
</section>
@endsection
