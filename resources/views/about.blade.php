@extends('layouts.app')

@section('content')
<div class="container my-5 py-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <h6 class="text-warning fw-bold text-uppercase">Who We Are</h6>
            <h2 class="display-5 fw-bold mb-4" style="color: var(--primary-dark);">Expert Tools for <span style="color: var(--accent-orange);">Professional</span> Results</h2>
            <p class="lead text-muted">BUILDPRO is Morocco's leading destination for premium construction tools, specialized tiling equipment, and high-quality painting supplies.</p>
            <p>Founded in Ait Melloul, we serve contractors and DIY enthusiasts across the kingdom with tools that guarantee durability and precision in every project.</p>
            <div class="row g-3 mt-2">
                <div class="col-sm-6">
                    <div class="p-3 border-start border-warning border-4 bg-light">
                        <h5 class="fw-bold mb-1">100% Quality</h5>
                        <small>Premium imported gear.</small>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 border-start border-warning border-4 bg-light">
                        <h5 class="fw-bold mb-1">Fast Delivery</h5>
                        <small>All over Morocco.</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <img src="https://unsplash.com" class="img-fluid rounded-4 shadow" alt="About BuildPro">
        </div>
    </div>
</div>
@endsection
