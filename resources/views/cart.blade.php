@extends('layouts.app')

@section('content')
<div class="container my-5 py-5">
    <h2 class="fw-bold mb-4 border-bottom pb-3">Shopping <span style="color: var(--accent-orange);">Cart</span></h2>

    @if(session('cart') && count(session('cart')) > 0)
        <div class="row g-4">
            <div class="col-lg-8">
                @foreach(session('cart') as $id => $item)
                    <div class="card mb-3 border-0 shadow-sm p-3">
                        <div class="row align-items-center">
                            <div class="col-3 col-md-2">
                                <img src="{{ $item['image'] }}" class="img-fluid rounded" alt="{{ $item['name'] }}">
                            </div>
                            <div class="col-6 col-md-7">
                                <h6 class="fw-bold mb-1">{{ $item['name'] }}</h6>
                                <p class="fw-bold mb-0" style="color: var(--accent-orange);">{{ $item['price'] }} DH</p>
                                <small class="text-muted">Quantity: {{ $item['quantity'] }}</small>
                            </div>
                            <div class="col-3 text-end">
                                {{-- رابط الحذف في Laravel --}}
                             <button class="btn btn-sm btn-outline-danger border-0 remove-from-cart" data-id="{{ $id }}">
    <i class="fa-solid fa-trash-can"></i>
</button>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="col-lg-4">
                <div class="card border-0 bg-dark text-white p-4 shadow">
                    <h5 class="fw-bold border-bottom border-secondary pb-3 mb-3">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-4">
                        <span>Grand Total:</span>
                        @php 
                            $total = 0;
                            foreach(session('cart') as $item) { $total += $item['price'] * $item['quantity']; }
                        @endphp
                        <span class="h4 fw-bold" style="color: var(--accent-orange);">{{ number_format($total, 2) }} DH</span>
                    </div>
                    <a href="{{ url('/checkout') }}" class="btn btn-warning w-100 fw-bold py-3 rounded-0 text-white" style="background-color: var(--accent-orange); border:none;">PROCEED TO CHECKOUT</a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="fa-solid fa-cart-shopping fa-4x text-light mb-3"></i>
            <h4 class="text-muted">Your cart is empty</h4>
            <a href="{{ url('/shop') }}" class="btn btn-dark mt-3 px-5 rounded-0">Continue Shopping</a>
        </div>
    @endif
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.remove-from-cart').on('click', function() {
        var id = $(this).data('id');
        var $row = $(this).closest('.card'); // الكارت الذي يحتوي المنتج

        $.ajax({
            url: "{{ route('cart.remove') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                id: id
            },
            success: function(response) {
                $row.fadeOut(300, function() { $(this).remove(); }); // اختفاء المنتج بحركة ناعمة
                $('.cart-badge').text(response.cart_count); // تحديث العداد
                $('.grand-total').text(response.total + ' DH'); // تحديث المجموع الكلي
                
                if(response.cart_count == 0) {
                    location.reload(); // إذا فرغت السلة تماماً أعد تحميل الصفحة لإظهار رسالة "السلة فارغة"
                }
            }
        });
    });
});
</script>

@endsection
