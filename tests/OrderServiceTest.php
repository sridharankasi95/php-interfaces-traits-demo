
<?php
use PHPUnit\Framework\TestCase;
use App\Services\OrderService;
use App\Domain\Order;
use App\Contracts\PaymentGateway;
use App\Contracts\Notifier;

final class OrderServiceTest extends TestCase
{
    public function testProcessOrder(): void
    {
        $gateway = new class implements PaymentGateway {
            private array $last = [];
            public function charge(float $amount, string $currency, array $meta = []): string {
                $this->last = ['status' => 'ok', 'amount' => $amount, 'currency' => $currency, 'meta' => $meta];
                return 'txn_test_123';
            }
            public function refund(string $transactionId, float $amount, array $meta = []): bool {
                $this->last = ['status' => 'refunded', 'transactionId' => $transactionId, 'amount' => $amount, 'meta' => $meta];
                return true;
            }
            public function getLastResponse(): array { return $this->last; }
        };

        $notifier = new class implements Notifier {
            public array $sent = [];
            public function send(string $to, string $subject, string $message, array $context = []): bool {
                $this->sent[] = compact('to', 'subject', 'message', 'context');
                return true;
            }
        };

        $service = new OrderService($gateway, $notifier);
        $order = new Order(1, 100.0, 'INR', 'a@b.com', '+91-9000000000');

        $txnId = $service->processOrder($order);
        $this->assertSame('txn_test_123', $txnId);
        $this->assertSame('paid', $order->status);
        $this->assertNotNull($order->transactionId);
    }
}
