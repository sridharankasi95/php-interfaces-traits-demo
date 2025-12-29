<?php

namespace App\Gateways;

use App\Contracts\PaymentGateway;
use App\Traits\LoggerTrait;

class StripeGateway implements PaymentGateway
{
    use LoggerTrait;

    public function pay(float $amount): bool
    {
        $this->log("Processing Stripe payment of \${$amount}");
        // Simulate payment processing
        return true;
    }

    public function refund(float $amount): bool
    {
        $this->log("Refunding Stripe payment of \${$amount}");
        // Simulate refund processing
        return true;
    }
}
