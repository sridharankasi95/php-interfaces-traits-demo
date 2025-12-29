
<?php
namespace App\Gateways;

use App\Contracts\PaymentGateway;
use App\Traits\LoggerTrait;
use App\Traits\RetryTrait;

class StripeGateway implements PaymentGateway
{
    use LoggerTrait, RetryTrait;

    private array $lastResponse = [];

    public function charge(float $amount, string $currency, array $meta = []): string
    {
        return $this->withRetry(function () use ($amount, $currency, $meta) {
            $this->logInfo('Stripe: charge request', compact('amount', 'currency', 'meta'));

            // Simulate API call
            $this->lastResponse = [
                'status'   => 'succeeded',
                'amount'   => $amount,
                'currency' => $currency,
                'meta'     => $meta
            ];

            $txnId = 'txn_stripe_' . bin2hex(random_bytes(4));
            $this->logInfo('Stripe: charge success', ['transactionId' => $txnId, 'response' => $this->lastResponse]);

            return $txnId;
        });
    }

    public function refund(string $transactionId, float $amount, array $meta = []): bool
    {
        return $this->withRetry(function () use ($transactionId, $amount, $meta) {
            $this->logInfo('Stripe: refund request', compact('transactionId', 'amount', 'meta'));

            // Simulate API call
            $this->lastResponse = [
                'status'        => 'refunded',
                'transactionId' => $transactionId,
                'amount'        => $amount,
                'meta'          => $meta
            ];

            $this->logInfo('Stripe: refund success', ['response' => $this->lastResponse]);
            return true;
        });
    }

    public function getLastResponse(): array
    {
        return $this->lastResponse;
    }
}
