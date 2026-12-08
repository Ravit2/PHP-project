@extends('layouts.admin')

@section('title', 'Manage Orders — ShopEase Admin')
@section('page_title', 'Order Management')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        class="form-control rounded-3"
                        placeholder="Search by order #, customer name, or email..."
                    >
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select rounded-3">
                        <option value="">All Statuses</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected($selectedStatus === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-admin-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    @if ($search !== '' || $selectedStatus !== '')
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-light border rounded-3">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light small text-uppercase text-secondary">
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Placed On</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="fw-bold">{{ $order->order_number }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $order->customer_name }}</div>
                                <div class="text-secondary" style="font-size: 0.78rem;">{{ $order->customer_email }}</div>
                            </td>
                            <td class="small">{{ $order->customer_phone }}</td>
                            <td>{{ $order->items_count }}</td>
                            <td class="fw-bold">${{ number_format((float) $order->total_amount, 2) }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $order->statusBadgeClass() }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="small text-secondary">{{ $order->created_at?->format('M d, Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-5">
                                No orders match your current filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="p-3 border-top">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
