@extends('layouts.app')

@section('content')
<style>
    /* تصميم البطاقة مطابق للصورة المرسلة */
    .best-seller-card {
        border: none;
        border-radius: 15px; /* زوايا منحنية كما في الصورة */
        background-color: #fff;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        padding: 15px;
    }
    
    .best-seller-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
    }

    /* حاوي الصورة - يجعل الصورة في المنتصف */
    .img-container-custom {
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 20px;
    }
    
    .img-container-custom img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain; /* لكي تظهر الأداة كاملة ولا يتم قصها */
        transition: transform 0.5s ease;
    }
    
    .best-seller-card:hover img {
        transform: scale(1.1); /* تأثير التقريب الذي طلبته */
    }

    /* سعر المنتج باللون البرتقالي */
    .price-orange {
        color: #ff6b00;
        font-weight: 800;
        font-size: 1.1rem;
    }

    /* الزر المنحني (Pill Shape) كما في الصورة */
    .btn-pill-custom {
        border: 2px solid #333;
        background: transparent;
        color: #333;
        border-radius: 50px; /* يجعل الزر بيضاوي الشكل */
        padding: 8px 20px;
        font-weight: 700;
        text-transform: capitalize;
        transition: 0.3s;
        width: 100%;
    }

    .btn-pill-custom:hover {
        background-color: #333;
        color: #fff;
    }

    /* تنسيق الفلاتر العلوية */
    .filter-link-active {
        color: #ff6b00 !important;
        border-bottom: 2px solid #ff6b00;
        font-weight: bold;
    }
    /* جعل شريط الفلاتر يلتصق بالأعلى عند النزول */
.sticky-filter-bar {
    position: sticky;
    top: 80px; /* هذه المسافة تعتمد على ارتفاع الهيدر عندك */
    z-index: 1000;
    background-color: rgba(255, 255, 255, 0.95); /* خلفية بيضاء شفافة قليلاً */
    padding: 15px 0;
    border-bottom: 1px solid #eee;
    backdrop-filter: blur(5px); /* تأثير ضبابي خلف الفلتر ليعطي شكلاً احترافياً */
    margin-bottom: 40px;
}

</style>

<div class="container my-5">
    <!-- العنوان العلوي -->
 <div class="sticky-filter-bar">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-uppercase mb-0" style="font-size: 1.2rem;">
                    OUR <span style="color: #ff6b00;">STORE</span>
                </h4>
            </div>
            
            <div class="filter-links">
                 <a href="{{ url('/shop') }}" class="text-dark text-decoration-none fw-bold small me-3 {{ !isset($category) ? 'filter-link-active' : '' }}">All Products</a>
                 @foreach(\App\Models\Category::all() as $cat)
                    <a href="{{ route('category.show', $cat->id) }}" class="text-dark text-decoration-none fw-bold small me-3 {{ (isset($category) && $category->id == $cat->id) ? 'filter-link-active' : '' }}">
                        {{ $cat->name }}
                    </a>
                 @endforeach
            </div>
        </div>
    </div>
</div>


    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-lg-3 col-md-4 col-6">
                <div class="card best-seller-card shadow-sm">
                    <!-- الصورة -->
                    <div class="img-container-custom">
                   <img src="{{ (isset($product->image) && file_exists(public_path('images/' . $product->image))) ? asset('images/' . $product->image) : asset('assets/image/no-image.png') }}" 
     class="img-fluid" 
     alt="{{ $product->product_name }}">
                    </div>

                    <!-- التفاصيل -->
                    <div class="card-body text-center p-0 d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #333;">{{ $product->product_name }}</h6>
                            <p class="price-orange mb-3">{{ number_format($product->price, 2) }} DH</p>
                        </div>
                        
                        <!-- زر الإضافة (بتصميم Pill) -->
                        <form class="add-to-cart-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn btn-pill-custom">
                                View Details
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">No products found in this category.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- JQuery لعمل الـ AJAX --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('.add-to-cart-form').on('submit', function(e) {
    e.preventDefault();
    
    var $form = $(this);
    var $btn = $form.find('button');
    var originalText = $btn.html();
    var formData = $form.serialize();

    $.ajax({
        url: "{{ route('cart.add') }}", // تأكد أن هذا المسار موجود في web.php
        method: "POST",
        data: formData,
        success: function(response) {
            // 1. تحديث رقم السلة في الهيدر
            $('.cart-badge').text(response.cart_count);
            
            // 2. تغيير شكل الزر لإعلام المستخدم بالنجاح
            $btn.html('<i class="fa fa-check"></i> Added').addClass('btn-success').removeClass('btn-dark');
            
            setTimeout(function() {
                $btn.html(originalText).addClass('btn-dark').removeClass('btn-success');
            }, 2000);
        },
        error: function() {
            alert('Error adding product. Please check connection.');
        }
    });
});

</script>
@endsection
