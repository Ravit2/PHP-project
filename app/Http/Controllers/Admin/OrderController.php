<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderStatusService $orderStatusService
    ) {
    }

    public function index(Request $request): View
    {
        $selectedStatus = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $ordersQuery = Order::with('user')
            ->withCount('items')
            ->latest();

        if ($selectedStatus !== '' && in_array($selectedStatus, Order::STATUSES, true)) {
            $ordersQuery->where('status', $selectedStatus);
        }

        if ($search !== '') {
            $ordersQuery->where(function ($query) use ($search): void {
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        return view('admin.orders.index', [
            'orders' => $ordersQuery->paginate(10)->withQueryString(),
            'statuses' => Order::STATUSES,
            'selectedStatus' => $selectedStatus,
            'search' => $search,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product.primaryImage']);

        $allowedNextStatuses = Order::ALLOWED_TRANSITIONS[$order->status] ?? [];

        return view('admin.orders.show', [
            'order' => $order,
            'allowedNextStatuses' => $allowedNextStatuses,
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $newStatus = (string) $request->validated('status');
        $wasCancelled = $order->status === Order::STATUS_CANCELLED;

        $updatedOrder = $this->orderStatusService->updateStatus($order, $newStatus);

        $message = sprintf(
            'Order %s status updated to %s.',
            $updatedOrder->order_number,
            ucfirst($updatedOrder->status)
        );

        if (! $wasCancelled && $updatedOrder->status === Order::STATUS_CANCELLED) {
            $message .= ' Product stock quantities have been restored.';
        }

        return redirect()
            ->route('admin.orders.show', $updatedOrder)
            ->with('success', $message);
    }
}
