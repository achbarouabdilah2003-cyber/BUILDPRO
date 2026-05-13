@extends('layouts.app')

@section('content')
<div class="container my-5 py-5">
    <div class="row g-5">
        <!-- نموذج بيانات الشحن -->
        <div class="col-md-7">
            <h4 class="mb-4 fw-bold">Shipping Details</h4>
            
            {{-- التعديل 1: أضفنا الرابط الصحيح ووسم POST --}}
            <form action="{{ route('checkout.store') }}" method="POST" class="p-4 bg-white shadow-sm rounded border-top border-warning border-4">
                @csrf
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label">Full Name</label>
                        {{-- التعديل 2: أضفنا name="fullname" --}}
                        <input type="text" name="fullname" class="form-control" placeholder="John Doe" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Phone Number</label>
                        {{-- التعديل 3: أضفنا name="phone" --}}
                        <input type="tel" name="phone" class="form-control" value="+212" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        {{-- التعديل 4: أضفنا name="address" --}}
                        <input type="text" name="address" class="form-control" placeholder="Ait Melloul, Agadir..." required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <select class="form-select">
                            <option>Agadir</option>
                            <option>Casablanca</option>
                            <option>Marrakech</option>
                        </select>
                    </div>
                </div>
                <hr class="my-4">
                {{-- التعديل 5: التأكد من أن الزر من نوع submit --}}
                <button type="submit" class="btn btn-warning w-100 py-3 fw-bold text-white shadow" style="background-color: #ff6b00; border:none;">
                    PLACE ORDER (Cash on Delivery)
                </button>
            </form>
        </div>

        <!-- ملخص الطلب -->
        <div class="col-md-5">
            <h4 class="d-flex justify-content-between align-items-center mb-4">
                <span class="fw-bold">Your Order</span>
                <span class="badge bg-warning rounded-pill text-dark">{{ session('cart') ? count(session('cart')) : 0 }}</span>
            </h4>
            <ul class="list-group mb-3 shadow-sm">
                @if(session('cart'))
                    @foreach(session('cart') as $item)
                    <li class="list-group-item d-flex justify-content-between lh-sm py-3">
                        <div>
                            <h6 class="my-0 fw-bold text-dark">{{ $item['name'] }} <small class="text-muted">(x{{ $item['quantity'] }})</small></h6>
                        </div>
                        <span class="fw-bold">{{ number_format($item['price'] * $item['quantity'], 2) }} DH</span>
                    </li>
                    @endforeach
                @else
                    <li class="list-group-item text-center py-4 text-muted">Your cart is empty</li>
                @endif

                <li class="list-group-item d-flex justify-content-between bg-light py-3">
                    <span class="fw-bold">Total (DH)</span>
                    @php $total = 0; if(session('cart')) { foreach(session('cart') as $item) { $total += $item['price'] * $item['quantity']; } } @endphp
                    <strong class="h5" style="color: #ff6b00;">{{ number_format($total, 2) }} DH</strong>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
