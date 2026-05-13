@extends('admin.layout')

@section('title', 'Manage Products')

@section('content') 
<style>
    /* تحسينات إضافية لتناسب التصميم الأبيض */
    .table thead th {
        background-color: #fcfcfc;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        padding: 15px;
        border-bottom: 1px solid #eee;
    }
    .table tbody td {
        padding: 15px;
        border-bottom: 1px solid #f9f9f9;
    }
    .product-img-card {
        width: 55px;
        height: 55px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #eee;
    }
    .price-tag {
        background: #f0f7ff;
        color: #0061ff;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.85rem;
    }
    .category-badge {
        background: #f5f5f5;
        color: #666;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
    }
    .action-btn {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: 0.3s;
        border: 1px solid #eee;
        background: #fff;
    }
    .action-btn:hover {
        background: #f8f8f8;
        transform: translateY(-2px);
    }
</style>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-800 mb-1" style="letter-spacing: -1px;">Products <span class="text-muted" style="font-size: 1.2rem;">({{ $products->count() }})</span></h1>
            <p class="text-muted mb-0">Manage your inventory and product catalog.</p>
        </div>
        <button class="btn btn-main shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fa fa-plus me-2"></i> Add New Product
        </button>
    </div>

    {{-- تنبيهات النجاح --}}
    @if(session('success'))
        <div class="alert bg-white border-0 shadow-sm d-flex align-items-center p-3 mb-4" style="border-radius: 15px; border-left: 5px solid #2ecc71 !important;">
            <i class="fa-solid fa-circle-check text-success me-3 fs-4"></i>
            <span class="fw-bold">{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="panel-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle m-0">
                <thead>
                    <tr class="small text-muted">
                        <th class="ps-4">Preview</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr>
                        <td class="ps-4">
                         <img src="{{ asset('images/' . $p->image) }}" 
     class="product-img-card shadow-sm" 
     style="width: 55px; height: 55px; object-fit: cover; border-radius: 12px;"
     onerror="this.onerror=null;this.src='{{ asset('assets/image/no-image.png') }}';">
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $p->product_name }}</div>
                            <small class="text-muted">ID: #{{ $p->id }}</small>
                        </td>
                        <td>
                            <span class="category-badge">
                                <i class="fa-solid fa-tag me-1" style="font-size: 10px;"></i> 
                                {{ $p->category->name ?? 'Uncategorized' }}
                            </span>
                        </td>
                        <td>
                            <span class="price-tag">{{ number_format($p->price, 2) }} DH</span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('products.edit', $p->id) }}" class="action-btn text-primary me-1" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            
                            <form action="{{ route('admin.products.delete', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product permanently?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn text-danger" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            @csrf
            <div class="modal-header border-0 p-4 pb-0">
                <h4 class="fw-800 m-0">New <span style="color: var(--accent-orange);">Product</span></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4">
                    <label class="form-label small fw-bold text-dark">Product Name</label>
                    <input type="text" name="product_name" class="form-control form-control-lg border-0 bg-light" placeholder="e.g. Portland Cement" style="border-radius: 12px; font-size: 0.95rem;" required>
                </div>
                <div class="row mb-4">
                    <div class="col-6">
                        <label class="form-label small fw-bold text-dark">Price (DH)</label>
                        <input type="number" step="0.01" name="price" class="form-control form-control-lg border-0 bg-light" placeholder="0.00" style="border-radius: 12px; font-size: 0.95rem;" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold text-dark">Category</label>
                        <select name="category_id" class="form-select form-select-lg border-0 bg-light" style="border-radius: 12px; font-size: 0.95rem;">
                            @foreach($categories as $c) 
                                <option value="{{$c->id}}">{{$c->name}}</option> 
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold text-dark">Upload Image</label>
                    <div class="border-2 border-dashed rounded-4 p-4 text-center bg-light position-relative">
                        <input type="file" name="image" class="form-control position-absolute opacity-0 w-100 h-100 top-0 start-0" style="cursor: pointer;" required>
                        <i class="fa-solid fa-cloud-arrow-up fs-2 text-muted mb-2"></i>
                        <p class="small text-muted m-0">Click or drag to upload product photo</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-main w-100 py-3" style="border-radius: 15px; font-size: 1rem;">
                    Confirm & Publish
                </button>
            </div>
        </form>
    </div>
</div>
@endsection