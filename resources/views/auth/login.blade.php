@extends('layouts.app')

@section('content')
<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg p-4 rounded-4">
                <h3 class="fw-bold mb-4 text-center">Welcome <span class="text-warning">Back</span></h3>
            <form action="{{ url('/login') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label small fw-bold">Email Address</label>
        <input type="email" name="email" class="form-control p-3 bg-light border-0" placeholder="name@example.com" required>
    </div>
    <div class="mb-4">
        <label class="form-label small fw-bold">Password</label>
        <input type="password" name="password" class="form-control p-3 bg-light border-0" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn btn-warning w-100 py-3 fw-bold text-white mb-3" style="background-color: var(--accent-orange); border:none;">SIGN IN</button>
</form>

            </div>
        </div>
    </div>
</div>
@endsection
