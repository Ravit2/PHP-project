<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::count() > 0) {
            return;
        }

        $customers = User::where('role', User::ROLE_CUSTOMER)->get();
        $products = Product::where('stock', '>', 0)->get();

        if ($customers->isEmpty() || $products->count() < 4) {
            return;
        }

        $sampleOrders = [
            [
                'customer_email' => 'customer@shopease.local',
                'order_number' => 'SE-20261201-1001',
                'status' => Order::STATUS_DELIVERED,
                'items' => [
                    ['index' => 0, 'qty' => 1],
                    ['index' => 3, 'qty' => 2],
                ],
            ],
            [
                'customer_email' => 'customer@shopease.local',
                'order_number' => 'SE-20261205-1002',
                'status' => Order::STATUS_SHIPPED,
                'items' => [
                    ['index' => 1, 'qty' => 1],
                ],
            ],
            [
                'customer_email' => 'dara@shopease.local',
                'order_number' => 'SE-20261206-1003',
                'status' => Order::STATUS_PROCESSING,
                'items' => [
                    ['index' => 2, 'qty' => 1],
                    ['index' => 4, 'qty' => 1],
                ],
            ],
            [
                'customer_email' => 'sreyneang@shopease.local',
                'order_number' => 'SE-20261207-1004',
                'status' => Order::STATUS_PENDING,
                'items' => [
                    ['index' => 6, 'qty' => 1],
                    ['index' => 10, 'qty' => 2],
                ],
            ],
            [
                'customer_email' => 'vichea@shopease.local',
                'order_number' => 'SE-20261208-1005',
                'status' => Order::STATUS_CANCELLED,
                'items' => [
                    ['index' => 11, 'qty' => 1],
                ],
            ],
        ];

        foreach ($sampleOrders as $orderData) {
            $customer = $customers->firstWhere('email', $orderData['customer_email']) ?? $customers->first();

            $subtotal = 0.0;
            $preparedItems = [];

            foreach ($orderData['items'] as $entry) {
                $product = $products->get($entry['index']) ?? $products->first();
                $qty = $entry['qty'];
                $unitPrice = (float) $product->price;
                $lineTotal = round($unitPrice * $qty, 2);
                $subtotal += $lineTotal;

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $unitPrice,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $order = Order::create([
                'user_id' => $customer->id,
                'order_number' => $orderData['order_number'],
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone ?? '+855 12 345 678',
                'shipping_address' => $customer->shipping_address ?? 'Phnom Penh, Cambodia',
                'payment_method' => 'cash_on_delivery',
                'status' => $orderData['status'],
                'subtotal' => round($subtotal, 2),
                'total_amount' => round($subtotal, 2),
            ]);

            foreach ($preparedItems as $itemRow) {
                OrderItem::create(array_merge(['order_id' => $order->id], $itemRow));
            }
        }
    }
}
