
<?php
namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Contracts\Notifier;
use App\Domain\Order;
use App\Traits\LoggerTrait;

class OrderService
{
    use LoggerTrait;

    public function __construct(
        private PaymentGateway $gateway,
        private Notifier $notifier
    ) {}

    public function processOrder(Order $order): string
    {
        $this->logInfo('Processing order', ['orderId' => $order->id]);

        // Example validation, inventory checks, etc. (omitted)
        $txnId = $this->gateway->charge($order->amount, $order->currency, ['orderId' => $order->id]);
        $order->transactionId = $txnId;
        $order->status = 'paid';

        // Notify customer
        $this->notifier->send(
            $order->customerEmail,
            'Your order was paid',
            "Order #{$order->id} was successfully charged. Transaction: $txnId",
            ['orderId' => $order->id]
        );

        $this->logInfo('Order processed', ['orderId' => $order->id, 'transactionId' => $txnId]);
        return $txnId;
    }

    public function refundOrder(Order $order, float $amount): bool
    {
        $this->logInfo('Refunding order', ['orderId' => $order->id, 'amount' => $amount]);

        if (!$order->transactionId) {
            throw new \RuntimeException('No transaction to refund for this order');
        }

        $ok = $this->gateway->refund($order->transactionId, $amount, ['orderId' => $order->id]);
        if ($ok) {
            $order->status = 'refunded';
            $this->notifier->send(
                $order->customerEmail,
                'Your order was refunded',
                "Order #{$order->id} refunded for {$amount} {$order->currency}.",
                ['orderId' => $order->id]
            );
        }

        return $ok;
    }
}
``
