<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderStatusService
{
    /**
     * Safely transition an order status inside a database transaction.
     * Restores product stock when an active order is cancelled.
     *
     * @throws ValidationException
     */
    public function updateStatus(Order $order, string $newStatus): Order
    {
        if ($order->status === $newStatus) {
            return $order;
        }

        if (! $order->canTransitionTo($newStatus)) {
            throw ValidationException::withMessages([
                'status' => sprintf(
                    'Invalid status transition from "%s" to "%s".',
                    ucfirst($order->status),
                    ucfirst($newStatus)
                ),
            ]);
        }

        return DB::transaction(function () use ($order, $newStatus): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedOrder->canTransitionTo($newStatus)) {
                throw ValidationException::withMessages([
                    'status' => sprintf(
                        'Invalid status transition from "%s" to "%s".',
                        ucfirst($lockedOrder->status),
                        ucfirst($newStatus)
                    ),
                ]);
            }

            if (
                $newStatus === Order::STATUS_CANCELLED
                && $lockedOrder->status !== Order::STATUS_CANCELLED
            ) {
                foreach ($lockedOrder->items as $item) {
                    if ($item->product_id === null) {
                        continue;
                    }

                    $product = Product::whereKey($item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($product !== null) {
                        $product->increment('stock', $item->quantity);
                    }
                }
            }

            $lockedOrder->status = $newStatus;
            $lockedOrder->save();

            return $lockedOrder;
        });
    }
}
