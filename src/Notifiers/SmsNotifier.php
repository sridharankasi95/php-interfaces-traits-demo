<?php

namespace App\Notifiers;

use App\Contracts\Notifier;
use App\Traits\LoggerTrait;
use App\Traits\RetryTrait;

class SmsNotifier implements Notifier
{
    use LoggerTrait;
    use RetryTrait;

    public function send(string $message, string $recipient): bool
    {
        return $this->retry(function () use ($message, $recipient) {
            $this->log("Sending SMS to {$recipient}: {$message}");
            // Simulate SMS sending
            return true;
        });
    }
}
