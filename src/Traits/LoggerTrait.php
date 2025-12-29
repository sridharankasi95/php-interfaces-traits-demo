<?php

namespace App\Traits;

trait LoggerTrait
{
    /**
     * Log a message
     */
    public function log(string $message): void
    {
        $timestamp = date('Y-m-d H:i:s');
        echo "[{$timestamp}] {$message}" . PHP_EOL;
    }
}
