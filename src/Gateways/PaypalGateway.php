
<?php
namespace App\Gateways;

use App\Contracts\PaymentGateway;
use App\Traits\LoggerTrait;

class PaypalGateway implements PaymentGateway
{
    use LoggerTrait;

    private array $lastResponse = [];

    public function charge(float $amount, string $currency, array $meta = []): string
    {
        $this->logInfo('PayPal: charge request', compact('amount', 'currency', 'meta'));

        // Simulate API call
        $this->lastResponse = [
            'status'   => 'completed',
            'amount'   => $amount,
            'currency' => $currency,
            'meta'     => $meta
        ];

        $txnId = 'txn_paypal_' . bin2hex(random_bytes(4));
        $this->logInfo('PayPal: charge success', ['transactionId' => $txnId, 'response' => $this->lastResponse]);

        return $txnId;
    }

    public function refund(string $transactionId, float $amount, array $meta = []): bool
    {
        $this->logInfo('PayPal: refund request', compact('transactionId', 'amount', 'meta'));

        // Simulate API call
        $this->lastResponse = [
            'status'        => 'refunded',
            'transactionId' => $transactionId,
            'amount'        => $amount,
            'meta'          => $meta
        ];

        $this->logInfo('PayPal: refund success', ['response' => $this->lastResponse]);
        return true;
    }

    public function getLastResponse(): array
    {
        return $this->lastResponse;
    }
}
