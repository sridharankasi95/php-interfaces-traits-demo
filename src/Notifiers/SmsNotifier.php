
<?php
namespace App\Notifiers;

use App\Contracts\Notifier;
use App\Traits\LoggerTrait;

class SmsNotifier implements Notifier
{
    use LoggerTrait;

    public function send(string $to, string $subject, string $message, array $context = []): bool
    {
        // Simulate sending SMS
        $this->logInfo('SMS sent', ['to' => $to, 'text' => $message, 'context' => $context]);
        return true;
    }
}
