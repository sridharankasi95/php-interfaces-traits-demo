<?php

namespace App\Contracts;

interface PaymentGateway
{
    /**
     * Process a payment
     */
    public function pay(float $amount): bool;

    /**
     * Refund a payment
     */
    public function refund(float $amount): bool;
}
