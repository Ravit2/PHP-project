@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number . ' — ShopEase Admin')
@section('page_title', 'Order Details: ' . $order->order_number)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-light btn-sm border rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Back to Orders
        </a>
    </div>

    <div class="row g-4">
        {{-- Purchased Products --}}
        <div class="col-lg-8">
            <div class="admin-card mb-4">
                <div class="admin-card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h6 fw-bold mb-0">Purchased Products</h2>
                        <small class="text-secondary">Prices and product names are preserved as checkout snapshots</small>
                    </div>
                    <span class="badge rounded-pill fs-6 {{ $order->statusBadgeClass() }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light small text-uppercase text-secondary">
                            <tr>
                                <th>Product</th>
                                <th>Unit Price</th>
                                <th>Qty</th>
                                <th class="text-end">Line Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @if ($item->product !== null)
                                                <img
                                                    src="{{ $item->product->primary_image_url }}"
                                                    alt="{{ $item->product_name }}"
                                                    class="rounded-3 border"
                                                    style="width: 48px; height: 48px; object-fit: cover;"
                                                >
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $item->product_name }}</div>
                                                @if ($item->product !== null)
                                                    <div class="small text-secondary">Current stock: {{ $item->product->stock }}</div>
                                                @else
                                                    <div class="small text-muted">Product archived</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>${{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end fw-bold">${{ number_format((float) $item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end fw-semibold">Subtotal</td>
                                <td class="text-end fw-semibold">${{ number_format((float) $order->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-bold fs-6">Total Amount</td>
                                <td class="text-end fw-bold fs-5 text-primary">${{ number_format((float) $order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right Column: Status Processing & Customer Details --}}
        <div class="col-lg-4 d-flex flex-column gap-4">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2 class="h6 fw-bold mb-0">Update Order Status</h2>
                </div>
                <div class="p-3">
                    @if (count($allowedNextStatuses) > 0)
                        <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label for="status" class="form-label small fw-semibold">Next Valid Status</label>
                                <select id="status" name="status" class="form-select rounded-3 @error('status') is-invalid @enderror" required>
                                    @foreach ($allowedNextStatuses as $nextStatus)
                                        <option value="{{ $nextStatus }}">{{ ucfirst($nextStatus) }}</option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="small text-secondary mb-3">
                                <i class="bi bi-info-circle text-primary me-1"></i>
                                Cancelling an order automatically restores purchased product stock inside a database transaction.
                            </div>

                            <button type="submit" class="btn btn-admin-primary w-100 py-2">
                                Update Status
                            </button>
                        </form>
                    @else
                        <div class="alert alert-secondary border-0 rounded-3 mb-0 small">
                            <i class="bi bi-lock-fill me-1"></i>
                            This order is <strong>{{ ucfirst($order->status) }}</strong> and cannot be changed further.
                        </div>
                    @endif
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-header">
                    <h2 class="h6 fw-bold mb-0">Customer &amp; Shipping Info</h2>
                </div>
                <div class="p-3 small d-grid gap-2">
                    <div>
                        <div class="text-secondary">Customer Name</div>
                        <div class="fw-semibold">{{ $order->customer_name }}</div>
                    </div>
                    <div>
                        <div class="text-secondary">Email</div>
                        <div class="fw-semibold">{{ $order->customer_email }}</div>
                    </div>
                    <div>
                        <div class="text-secondary">Phone</div>
                        <div class="fw-semibold">{{ $order->customer_phone }}</div>
                    </div>
                    <div>
                        <div class="text-secondary">Shipping Address</div>
                        <div class="fw-semibold">{{ $order->shipping_address }}</div>
                    </div>
                    <div>
                        <div class="text-secondary">Payment Method</div>
                        <div class="fw-semibold">{{ str_replace('_', ' ', ucwords($order->payment_method, '_')) }}</div>
                    </div>
                    <div>
                        <div class="text-secondary">Order Date</div>
                        <div class="fw-semibold">{{ $order->created_at?->format('M d, Y h:i A') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
