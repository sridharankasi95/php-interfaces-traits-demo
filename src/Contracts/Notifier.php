<?php

namespace App\Contracts;

interface Notifier
{
    /**
     * Send a notification
     */
    public function send(string $message, string $recipient): bool;
}
