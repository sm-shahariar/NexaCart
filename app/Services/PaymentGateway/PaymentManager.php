<?php

namespace App\Services\PaymentGateway;

use App\Enums\PaymentMethod;
use App\Services\PaymentGateway\PaymentGatewayInterface;
use App\Services\PaymentGateway\SSLCommerzGateway;

class PaymentManager
{
    public function gateway(PaymentMethod $method): PaymentGatewayInterface
    {
        return match($method) {
            PaymentMethod::SSLCOMMERZ => app(SSLCommerzGateway::class)
        };
    }
}
