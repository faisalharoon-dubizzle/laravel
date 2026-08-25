<?php

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;

class StripePaymentGateway implements PaymentGatewayInterface
{
    public function charge(float $amount): string
    {
        // In real world Stripe API will hit.
        return "Successfully charged {$amount} PKR via Stripe! calling from StripePaymentGateway class";
    }
}