
<?php
namespace App\Notifiers;

use App\Contracts\Notifier;
use App\Traits\LoggerTrait;

class EmailNotifier implements Notifier
{
    use LoggerTrait;

    public function send(string $to, string $subject, string $message, array $context = []): bool
    {
        // Simulate sending email
        $this->logInfo('Email sent', compact('to', 'subject') + ['context' => $context]);
        return true;
    }
}
