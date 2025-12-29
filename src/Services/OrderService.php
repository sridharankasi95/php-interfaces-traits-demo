<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Contracts\Notifier;
use App\Domain\Order;
use App\Traits\LoggerTrait;

class OrderService
{
    use LoggerTrait;

    private PaymentGateway $paymentGateway;
    private Notifier $notifier;

    public function __construct(PaymentGateway $paymentGateway, Notifier $notifier)
    {
        $this->paymentGateway = $paymentGateway;
        $this->notifier = $notifier;
    }

    public function processOrder(Order $order): bool
    {
        try {
            $this->log("Processing order {$order->getId()}");

            if (!$this->paymentGateway->pay($order->getAmount())) {
                throw new \Exception("Payment failed for order {$order->getId()}");
            }

            $order->setStatus('paid');
            $this->log("Order {$order->getId()} has been paid");

            $this->notifier->send(
                "Your order has been processed successfully!",
                "customer@example.com"
            );

            return true;
        } catch (\Exception $e) {
            $this->log("Error processing order: " . $e->getMessage());
            return false;
        }
    }

    public function refundOrder(Order $order): bool
    {
        try {
            $this->log("Refunding order {$order->getId()}");

            if (!$this->paymentGateway->refund($order->getAmount())) {
                throw new \Exception("Refund failed for order {$order->getId()}");
            }

            $order->setStatus('refunded');
            $this->log("Order {$order->getId()} has been refunded");

            $this->notifier->send(
                "Your refund has been processed successfully!",
                "customer@example.com"
            );

            return true;
        } catch (\Exception $e) {
            $this->log("Error refunding order: " . $e->getMessage());
            return false;
        }
    }
}
