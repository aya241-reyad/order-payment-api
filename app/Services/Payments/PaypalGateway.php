<?php

namespace App\Services\Payments;

class PaypalGateway implements PaymentGatewayInterface
{
    public function processPayment(float $amount): array
    {
        // As I Sumulate PaypalGateway
        return [
            'status' => 'successful',
            'transaction_id' => 'PP' . rand(1000, 9999)
        ];
    }
}
