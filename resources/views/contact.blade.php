@extends('layouts.app')

@section('content')
<div class="container my-5 py-5">
    <div class="row g-5">
        <div class="col-lg-4">
            <div class="p-4 bg-dark text-white rounded-4 h-100">
                <h4 class="fw-bold mb-4">Contact Information</h4>
                <div class="d-flex mb-4">
                    <i class="fa-solid fa-location-dot text-warning fs-4 me-3"></i>
                    <p class="mb-0 small">Ait Melloul, Industrial Zone, Morocco</p>
                </div>
                <div class="d-flex mb-4">
                    <i class="fa-solid fa-phone text-warning fs-4 me-3"></i>
                    <p class="mb-0 small">+212 650 573 127</p>
                </div>
                <div class="d-flex mb-4">
                    <i class="fa-solid fa-envelope text-warning fs-4 me-3"></i>
                    <p class="mb-0 small">support@stor.ma</p>
                </div>
                <hr class="border-secondary my-5">
                <div class="social-icons">
                    <a href="#" class="text-white me-3 fs-5"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="text-white me-3 fs-5"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <h3 class="fw-bold mb-4">Send us a message</h3>
            <form action="#" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Your Name</label>
                    <input type="text" class="form-control p-3 shadow-sm border-0 bg-light">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Email Address</label>
                    <input type="email" class="form-control p-3 shadow-sm border-0 bg-light">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Message</label>
                    <textarea class="form-control p-3 shadow-sm border-0 bg-light" rows="5" placeholder="How can we help you?"></textarea>
                </div>
                <div class="col-12">
                    <button class="btn btn-warning px-5 py-3 fw-bold text-white rounded-0" style="background-color: var(--accent-orange); border:none;">SEND MESSAGE</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
