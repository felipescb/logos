<?php

namespace App\Helpers;

class ErrorReference
{
    /**
     * Generate a short, unique error reference code and log the full error.
     *
     * Returns the reference code so the caller can show it to the user.
     */
    public static function log(string $context, \Throwable $e, array $extra = []): string
    {
        $ref = strtoupper(dechex(time())) . '-' . strtoupper(bin2hex(random_bytes(3)));

        \Log::error("[{$ref}] {$context}", array_merge([
            'error' => $e->getMessage(),
        ], $extra));

        return $ref;
    }
}
