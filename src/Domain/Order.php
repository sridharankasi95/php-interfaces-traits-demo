
<?php
namespace App\Domain;

class Order
{
    public function __construct(
        public readonly int $id,
        public float $amount,
        public string $currency,
        public string $customerEmail,
        public string $customerPhone,
        public string $status = 'pending',
        public ?string $transactionId = null
    ) {}
}
