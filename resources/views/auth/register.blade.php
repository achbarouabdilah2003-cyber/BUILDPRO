@extends('layouts.app')

@section('content')
<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg p-4 rounded-4">
                <h3 class="fw-bold mb-4 text-center">Create <span class="text-warning">Account</span></h3>
                <p class="text-center text-muted small mb-4">Join BUILDPRO today for professional tools and exclusive offers.</p>
     @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                <form action="{{ url('/register') }}" method="POST">
    @csrf
    <div class="row g-3">
        <!-- الاسم الكامل -->
        <div class="col-md-12">
            <label class="form-label small fw-bold">Full Name</label>
            <input type="text" name="fullname" class="form-control p-3 bg-light border-0" placeholder="John Doe" required>
        </div>

        <!-- البريد الإلكتروني -->
        <div class="col-md-12">
            <label class="form-label small fw-bold">Email Address</label>
            <input type="email" name="email" class="form-control p-3 bg-light border-0" placeholder="name@example.com" required>
        </div>

        <!-- رقم الهاتف -->
        <div class="col-md-12">
            <label class="form-label small fw-bold">Phone Number</label>
            <input type="text" name="phone" class="form-control p-3 bg-light border-0" placeholder="+212 600 000 000">
        </div>

        <!-- العنوان -->
        <div class="col-md-12">
            <label class="form-label small fw-bold">Address</label>
            <textarea name="address" class="form-control p-3 bg-light border-0" rows="2" placeholder="Your delivery address"></textarea>
        </div>

        <!-- كلمة المرور -->
        <div class="col-md-6">
            <label class="form-label small fw-bold">Password</label>
            <input type="password" name="password" class="form-control p-3 bg-light border-0" placeholder="••••••••" required>
        </div>

        <!-- تأكيد كلمة المرور -->
        <div class="col-md-6">
            <label class="form-label small fw-bold">Confirm</label>
            <input type="password" name="password_confirmation" class="form-control p-3 bg-light border-0" placeholder="••••••••" required>
        </div>

        <div class="col-12 mt-4">
            <button type="submit" class="btn btn-warning w-100 py-3 fw-bold text-white shadow-sm" style="background-color: var(--accent-orange); border:none;">
                CREATE ACCOUNT
            </button>
        </div>
    </div>
</form>

            </div>
        </div>
    </div>
</div>
@endsection
