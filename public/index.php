
<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Domain\Order;
use App\Gateways\StripeGateway;
// use App\Gateways\PaypalGateway;
use App\Notifiers\EmailNotifier;
// use App\Notifiers\SmsNotifier;
use App\Services\OrderService;

// Choose implementations (swappable thanks to interfaces)
$gateway  = new StripeGateway();     // try switching to new PaypalGateway()
$notifier = new EmailNotifier();     // try switching to new SmsNotifier()

$orderService = new OrderService($gateway, $notifier);

$order = new Order(
    id: 12345,
    amount: 999.00,
    currency: 'INR',
    customerEmail: 'customer@example.com',
    customerPhone: '+91-9876543210'
);

$txnId = $orderService->processOrder($order);
echo "Transaction ID: $txnId\n";

sleep(1);

$orderService->refundOrder($order, 499.00);
echo "Order status: {$order->status}\n";
