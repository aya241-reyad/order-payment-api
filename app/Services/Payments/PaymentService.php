<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function processPayment(Order $order, string $method)
    {
        if ($order->status !== 'confirmed') {
            throw new \Exception('Payment can only be processed for confirmed orders');
        }

        $gateway = PaymentGatewayFactory::make($method);
        $result = $gateway->processPayment($order->total_amount);

        return DB::transaction(function () use ($order, $method, $result) {
            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => $method,
                'status' => $result['status'],
                'amount' => $order->total_amount
            ]);

            return $payment;
        });
    }
}
