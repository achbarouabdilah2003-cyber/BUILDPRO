@extends('admin.layout') {{-- تأكد أن اسم الملف هو layout.blade.php داخل مجلد admin --}}

@section('title', 'Control Panel')

@section('content')
<style>
    :root { 
        --soft-bg: #ffffff; 
        --accent-blue: #0061ff; 
        --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    }
    
    /* تحسين البطاقات الإحصائية لتكون أكثر بياضاً ونقاءً */
    .stat-card-prime { 
        border-radius: 24px; 
        border: 1px solid #f0f0f0; 
        padding: 25px; 
        background: #fff;
        position: relative; 
        transition: all 0.3s ease; 
        box-shadow: var(--card-shadow);
        cursor: pointer;
    }
    
    .stat-card-prime:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.07); 
    }

    /* نصوص البطاقات الإحصائية */
    .stat-label { color: #888; font-size: 0.75rem; font-weight: 700; letter-spacing: 1px; display: block; margin-bottom: 5px; }
    .stat-value { color: #000; font-weight: 800; font-size: 1.8rem; margin: 0; }
    .stat-icon-box { 
        width: 45px; height: 45px; border-radius: 12px; 
        display: flex; align-items: center; justify-content: center; 
        margin-bottom: 15px;
    }

    /* ألوان أيقونات البطاقات */
    .icon-blue { background: #eef4ff; color: #0061ff; }
    .icon-purple { background: #f5eeff; color: #764ba2; }
    .icon-green { background: #eefff6; color: #2ecc71; }
    .icon-orange { background: #fff5ee; color: #ff6b00; }

    .btn-quick-action { 
        display: flex; align-items: center; justify-content: center; 
        padding: 16px; border-radius: 16px; font-weight: 700; 
        transition: 0.3s; text-decoration: none; margin-bottom: 15px; 
    }
    
    .btn-add-primary { background-color: #000; color: #fff !important; }
    .btn-add-primary:hover { background-color: var(--accent-blue); }
    
    .btn-inventory-outline { background-color: #fff; color: #000; border: 1px solid #eee; }
    .btn-inventory-outline:hover { background-color: #f9f9f9; }

    .panel-card { 
        background: #fff; 
        border-radius: 24px; 
        padding: 30px; 
        box-shadow: var(--card-shadow); 
        border: 1px solid #f0f0f0; 
    }
</style>

<div class="container-fluid">
    {{-- تنبيهات المخزون --}}
    @if ($data['out_of_stock'] > 0)
        <div class="alert bg-white border-0 shadow-sm d-flex align-items-center p-3 mb-4" style="border-radius: 15px; border-left: 5px solid #ff3b30 !important;">
            <i class="fa-solid fa-triangle-exclamation text-danger me-3 fs-4"></i>
            <div class="flex-grow-1">
                <span class="fw-bold d-block">Attention Required</span>
                <small class="text-muted">There are {{ $data['out_of_stock'] }} products currently out of stock.</small>
            </div>
            <a href="{{ route('admin.products') }}" class="btn btn-dark btn-sm rounded-pill px-4">View All</a>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h1 class="fw-800 mb-1" style="letter-spacing: -1px;">Dashboard</h1>
            <p class="text-muted mb-0">Welcome back, here is what's happening today.</p>
        </div>

        <form action="{{ route('admin.dashboard') }}" method="GET" class="calendar-container d-flex align-items-center bg-white px-3 py-2 rounded-pill shadow-sm border">
            <i class="fa-solid fa-calendar-day text-muted me-2"></i>
            <input type="text" name="filter_date" id="calendarPicker" value="{{ $filterDate }}" class="border-0 bg-transparent fw-bold" style="outline: none; width: 110px; font-size: 0.9rem;">
            <button type="submit" class="btn btn-primary btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                <i class="fa-solid fa-check fs-xs" style="font-size: 10px;"></i>
            </button>
        </form>
    </div>

    {{-- البطاقات الإحصائية بنمط أبيض نقي --}}
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card-prime">
                <div class="stat-icon-box icon-blue"><i class="fa-solid fa-users"></i></div>
                <span class="stat-label">TOTAL USERS</span>
                <h2 class="stat-value">{{ number_format($data['user_count']) }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card-prime">
                <div class="stat-icon-box icon-purple"><i class="fa-solid fa-box-open"></i></div>
                <span class="stat-label">PRODUCTS</span>
                <h2 class="stat-value">{{ number_format($data['all_products_count']) }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card-prime">
                <div class="stat-icon-box icon-green"><i class="fa-solid fa-cart-shopping"></i></div>
                <span class="stat-label">NEW ORDERS</span>
                <h2 class="stat-value">{{ number_format($data['order_count']) }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card-prime">
                <div class="stat-icon-box icon-orange"><i class="fa-solid fa-coins"></i></div>
                <span class="stat-label">REVENUE</span>
                <h2 class="stat-value">{{ number_format($data['total_revenue']) }} <span style="font-size: 1rem; color: #999;">MAD</span></h2>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold m-0">Recent Products Status</h6>
                    <a href="{{ route('admin.products') }}" class="text-decoration-none small fw-bold text-primary">View Inventory</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="text-muted border-0">
                            <tr style="font-size: 0.8rem;">
                                <th class="border-0 ps-0">PRODUCT</th>
                                <th class="border-0">STOCK</th>
                                <th class="border-0">STATUS</th>
                                <th class="border-0 text-end pe-0">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['recent_products'] as $rp)
                            <tr class="border-bottom-0">
                                <td class="ps-0 py-3">
                                    <div class="d-flex align-items-center">
                                       <img src="{{ asset('images/' . $rp->image) }}" 
     class="rounded-3 me-3" 
     style="width:45px; height:45px; object-fit:cover; border: 1px solid #f0f0f0;"
     onerror="this.onerror=null;this.src='{{ asset('assets/image/no-image.png') }}';">
                                        <span class="fw-bold">{{ $rp->product_name }}</span>
                                    </div>
                                </td>
                                <td class="fw-bold">{{ $rp->stock }}</td>
                                <td>
                                    @if($rp->stock <= 0)
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Out of Stock</span>
                                    @else
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Available</span>
                                    @endif
                                </td>
                                <td class="text-end pe-0">
                                    <a href="{{ route('products.edit', $rp->id) }}" class="btn btn-light btn-sm rounded-circle" style="width: 35px; height: 35px;"><i class="fa-solid fa-pen text-muted"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel-card mb-4">
                <h6 class="fw-bold mb-4">Quick Actions</h6>
                <a href="{{ route('admin.products') }}" class="btn-quick-action btn-add-primary shadow-sm">
                    <i class="fa-solid fa-plus me-2"></i> New Product
                </a>
                <a href="{{ route('admin.orders') }}" class="btn-quick-action btn-inventory-outline">
                    <i class="fa-solid fa-file-invoice me-2"></i> View Orders
                </a>
            </div>

            <div class="panel-card">
                <h6 class="fw-bold mb-4">Low Stock Monitor</h6>
                @foreach($data['recent_products']->where('stock', '<=', 5) as $cs)
                    <div class="d-flex justify-content-between align-items-center p-3 mb-2 rounded-3 bg-light bg-opacity-50">
                        <span class="small fw-bold">{{ $cs->product_name }}</span>
                        <span class="badge {{ $cs->stock <= 0 ? 'bg-danger' : 'bg-warning' }} rounded-pill">{{ $cs->stock }} left</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection