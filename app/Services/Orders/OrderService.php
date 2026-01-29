<?php

namespace App\Services\Orders;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createOrder($user, $items)
    {
        return DB::transaction(function () use ($user, $items) {
            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'total_amount' => 0,
            ]);

            $total = 0;
            foreach ($items as $item) {
                $orderItem = new OrderItem([
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
                $order->items()->save($orderItem);
                $total += $item['price'] * $item['quantity'];
            }

            $order->total_amount = $total;
            $order->save();

            return $order;
        });
    }


    public function updateOrder($order, $data)
{
    return DB::transaction(function () use ($order, $data) {

        if (isset($data['status'])) {
            $order->status = $data['status'];
        }

        if (isset($data['items'])) {
            $order->items()->delete();

            $total = 0;
            foreach ($data['items'] as $item) {
                $order->items()->create([
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
                $total += $item['quantity'] * $item['price'];
            }
            $order->total_amount = $total;
        }

        $order->save();

        return $order->load('items');
    });
}

}
