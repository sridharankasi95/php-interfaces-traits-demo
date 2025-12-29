<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Domain\Order;
use App\Gateways\StripeGateway;
use App\Notifiers\EmailNotifier;
use App\Services\OrderService;

// Create instances
$paymentGateway = new StripeGateway();
$notifier = new EmailNotifier();
$orderService = new OrderService($paymentGateway, $notifier);

// Create an order
$order = new Order('ORDER-001', 99.99);

// Process the order
echo "=== Processing Order ===" . PHP_EOL;
$orderService->processOrder($order);

echo PHP_EOL . "=== Order Status ===" . PHP_EOL;
echo "Order ID: " . $order->getId() . PHP_EOL;
echo "Amount: $" . $order->getAmount() . PHP_EOL;
echo "Status: " . $order->getStatus() . PHP_EOL;
