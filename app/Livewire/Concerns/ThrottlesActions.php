<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

trait ThrottlesActions
{
    /**
     * Enforce a rate limit on the current action.
     *
     * Throws a ValidationException (which Livewire renders as a field error)
     * if the limit is exceeded. The key is scoped to the authenticated user
     * and the calling method name by default.
     *
     * @param  int    $maxAttempts  Maximum attempts allowed within the decay window
     * @param  int    $decaySeconds Seconds before the counter resets
     * @param  string|null $key     Custom rate-limit key (auto-generated if null)
     */
    protected function throttle(int $maxAttempts = 5, int $decaySeconds = 60, ?string $key = null): void
    {
        $key ??= $this->resolveThrottleKey();

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'throttle' => [__('errors.throttled', ['seconds' => $seconds])],
            ]);
        }

        RateLimiter::hit($key, $decaySeconds);
    }

    protected function resolveThrottleKey(): string
    {
        $caller = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3)[2]['function'] ?? 'unknown';

        return 'livewire-action:' . auth()->id() . ':' . static::class . ':' . $caller;
    }
}
