<?php

namespace App\Services\Payments;

interface PaymentGatewayInterface
{
    public function processPayment(float $amount): array;
}
