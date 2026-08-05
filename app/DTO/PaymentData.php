<?php

namespace App\DTO;

use App\Enums\PaymentMethod;

class PaymentData
{
    // Data from the payment gateway
    public function __construct(
        public readonly int $orderId,
        public readonly ?float $amount,
        public readonly string $currency,
        public readonly ?string $customerName,
        public readonly ?string $customerEmail,
        public readonly ?string $customerPhone,
        public readonly string $successUrl,
        public readonly string $failUrl,
        public readonly string $cancelUrl,
        public readonly string $ipnUrl,
        public readonly PaymentMethod $paymentMethod,
    ) {}
}
