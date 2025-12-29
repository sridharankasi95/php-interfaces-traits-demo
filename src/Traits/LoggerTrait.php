
<?php
namespace App\Traits;

/**
 * Lightweight logger. In real apps, inject a PSR-3 LoggerInterface (Monolog).
 */
trait LoggerTrait
{
    protected function logInfo(string $message, array $context = []): void
    {
        $this->writeLog('INFO', $message, $context);
    }

    protected function logError(string $message, array $context = []): void
    {
        $this->writeLog('ERROR', $message, $context);
    }

    private function writeLog(string $level, string $message, array $context): void
    {
        $ts = (new \DateTimeImmutable())->format('Y-m-d H:i:s');
        echo "[$ts][$level] $message " . json_encode($context) . PHP_EOL;
    }
}
