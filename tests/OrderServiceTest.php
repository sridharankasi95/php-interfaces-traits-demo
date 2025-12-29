<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Domain\Order;
use App\Services\OrderService;
use App\Contracts\PaymentGateway;
use App\Contracts\Notifier;

class OrderServiceTest extends TestCase
{
    private OrderService $orderService;
    private PaymentGateway $paymentGateway;
    private Notifier $notifier;

    protected function setUp(): void
    {
        // Create mock implementations
        $this->paymentGateway = $this->createMock(PaymentGateway::class);
        $this->notifier = $this->createMock(Notifier::class);
        
        $this->orderService = new OrderService(
            $this->paymentGateway,
            $this->notifier
        );
    }

    public function testProcessOrderSuccess(): void
    {
        $this->paymentGateway->method('pay')->willReturn(true);
        $this->notifier->method('send')->willReturn(true);

        $order = new Order('ORDER-001', 99.99);
        $result = $this->orderService->processOrder($order);

        $this->assertTrue($result);
        $this->assertEquals('paid', $order->getStatus());
    }

    public function testRefundOrderSuccess(): void
    {
        $this->paymentGateway->method('refund')->willReturn(true);
        $this->notifier->method('send')->willReturn(true);

        $order = new Order('ORDER-001', 99.99, 'paid');
        $result = $this->orderService->refundOrder($order);

        $this->assertTrue($result);
        $this->assertEquals('refunded', $order->getStatus());
    }
}
