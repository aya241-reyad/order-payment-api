<?php

namespace App\Services\Payments;

class CreditCardGateway implements PaymentGatewayInterface
{
    public function processPayment(float $amount): array
    {
        // As I Sumulate CreditCardGateway
        return [
            'status' => 'successful',
            'transaction_id' => 'CC' . rand(1000, 9999)
        ];
    }
}
