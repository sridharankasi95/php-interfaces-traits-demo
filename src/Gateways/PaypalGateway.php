<?php

namespace App\Gateways;

use App\Contracts\PaymentGateway;
use App\Traits\LoggerTrait;
use App\Traits\RetryTrait;

class PaypalGateway implements PaymentGateway
{
    use LoggerTrait;
    use RetryTrait;

    public function pay(float $amount): bool
    {
        return $this->retry(function () use ($amount) {
            $this->log("Processing PayPal payment of \${$amount}");
            // Simulate payment processing
            return true;
        });
    }

    public function refund(float $amount): bool
    {
        return $this->retry(function () use ($amount) {
            $this->log("Refunding PayPal payment of \${$amount}");
            // Simulate refund processing
            return true;
        });
    }
}
