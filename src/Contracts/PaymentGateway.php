
<?php
namespace App\Contracts;

interface PaymentGateway
{
    /** @return string transaction ID */
    public function charge(float $amount, string $currency, array $meta = []): string;

    /** @return bool success */
    public function refund(string $transactionId, float $amount, array $meta = []): bool;

    /** Useful for debugging or audit */
    public function getLastResponse(): array;
}
