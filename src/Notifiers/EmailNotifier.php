<?php

namespace App\Notifiers;

use App\Contracts\Notifier;
use App\Traits\LoggerTrait;

class EmailNotifier implements Notifier
{
    use LoggerTrait;

    public function send(string $message, string $recipient): bool
    {
        $this->log("Sending email to {$recipient}: {$message}");
        // Simulate email sending
        return true;
    }
}
