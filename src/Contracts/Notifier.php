
<?php
namespace App\Contracts;

interface Notifier
{
    /** @return bool success */
    public function send(string $to, string $subject, string $message, array $context = []): bool;
}
