<?php

namespace App\Services\PaymentGateway;

use App\DTO\PaymentData;

Interface PaymentGatewayInterface
{
    public function pay(PaymentData $paymentData, string $transactionId): array;
    public function verify(string $validationId): array;
    public function refund(string $transactionId, float $amount, string $reason): array;
}
