<?php

namespace App\Traits;

trait RetryTrait
{
    /**
     * Retry a callable
     */
    public function retry(callable $callback, int $attempts = 3, int $delay = 1000): mixed
    {
        $exception = null;

        for ($i = 0; $i < $attempts; $i++) {
            try {
                return $callback();
            } catch (\Exception $e) {
                $exception = $e;
                if ($i < $attempts - 1) {
                    usleep($delay * 1000);
                }
            }
        }

        throw $exception ?? new \Exception('Max retries exceeded');
    }
}
