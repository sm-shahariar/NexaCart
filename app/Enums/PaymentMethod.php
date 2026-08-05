<?php

namespace App\Enums;

enum PaymentMethod: string
{
    // Case for Payment Method that helps to make payment and receive payment.
    case SSLCOMMERZ = 'sslcommerz';
    case STRIPE = 'stripe';
    case PAYPAL = 'paypal';
    case SURJOPAY = 'surjopay';
}