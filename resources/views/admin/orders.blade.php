@extends('admin.layout')

@section('title', 'Manage Orders')

@section('content')
<style>
    /* تنسيقات خاصة بجدول الطلبات */
    .order-id-badge {
        background: #f0f4f8;
        color: #0061ff;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 0.85rem;
        border: 1px solid #e2e8f0;
    }
    .customer-name {
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 2px;
    }
    .order-amount {
        font-weight: 800;
        color: #000;
        font-size: 0.95rem;
    }
    .status-pill {
        font-weight: 600;
        font-size: 0.75rem;
        padding: 6px 14px;
        border-radius: 50px;
        letter-spacing: 0.3px;
    }
    .btn-view-details {
        background: #fff;
        border: 1px solid #eee;
        color: #555;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .btn-view-details:hover {
        background: #000;
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .table thead th {
        background-color: #fcfcfc;
        border-bottom: 1px solid #eee;
        color: #888;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        padding: 18px 15px;
    }
</style>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h1 class="fw-800 mb-1" style="letter-spacing: -1px;">Customer <span style="color: var(--accent-orange);">Orders</span></h1>
            <p class="text-muted mb-0">Monitor and process your store's recent transactions.</p>
        </div>
        <div class="bg-white border px-4 py-2 rounded-4 shadow-sm">
            <span class="text-muted small fw-bold">Total Sales: </span>
            <span class="fw-800 text-dark">{{ $orders->count() }}</span>
        </div>
    </div>

    <div class="panel-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle m-0">
                <thead>
                    <tr>
                        <th class="ps-4">Order ID</th>
                        <th>Customer</th>
                        <th>Phone Number</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date Received</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="ps-4">
                            <span class="order-id-badge">#{{ $order->id }}</span>
                        </td>
                        <td>
                            <div class="customer-name">{{ $order->fullname }}</div>
                            <div class="text-muted small"><i class="fa-solid fa-location-dot me-1"></i> {{ $order->address }}</div>
                        </td>
                        <td class="fw-500">{{ $order->phone }}</td>
                        <td>
                            <div class="order-amount">{{ number_format($order->total_amount, 2) }} <small class="text-muted" style="font-size: 0.7rem;">MAD</small></div>
                        </td>
                        <td>
                            @if($order->status == 'pending')
                                <span class="status-pill bg-warning bg-opacity-10 text-warning">
                                    <i class="fa-solid fa-clock me-1"></i> Pending
                                </span>
                            @elseif($order->status == 'completed')
                                <span class="status-pill bg-success bg-opacity-10 text-success">
                                    <i class="fa-solid fa-check-circle me-1"></i> Completed
                                </span>
                            @else
                                <span class="status-pill bg-light text-secondary border">
                                    {{ ucfirst($order->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="text-muted" style="font-size: 0.85rem;">
                            {{ $order->created_at ? $order->created_at : 'Just now' }}
                        </td>
                        <td class="text-end pe-4">
                            <button class="btn-view-details shadow-sm">
                                <i class="fa-solid fa-arrow-right-to-bracket me-2" style="font-size: 0.8rem;"></i>Details
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection