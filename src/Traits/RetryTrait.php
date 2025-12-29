
<?php
namespace App\Traits;

/**
 * Simple exponential backoff retry helper for transient failures.
 */
trait RetryTrait
{
    /**
     * @param callable $fn the function to execute that may throw
     * @param int $maxRetries number of retries
     * @param int $initialDelayMs delay before first retry (ms)
     * @return mixed result of $fn
     */
    protected function withRetry(callable $fn, int $maxRetries = 3, int $initialDelayMs = 100)
    {
        $attempt = 0;
        $delay = $initialDelayMs;
        while (true) {
            try {
                return $fn();
            } catch (\Throwable $e) {
                $attempt++;
                if ($attempt > $maxRetries) {
                    throw $e;
                }
                usleep($delay * 1000);
                $delay *= 2; // exponential backoff
            }
        }
    }
}
