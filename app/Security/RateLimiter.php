<?php
declare(strict_types=1);

namespace FoxitiPortal\Security;

/**
 * Simple in-memory rate limiter using PHP sessions.
 * Limits actions per IP+key within a time window.
 */
final class RateLimiter
{
    private int $limit;
    private int $windowSeconds;

    public function __construct(int $limit = 5, int $windowSeconds = 900)
    {
        $this->limit = $limit;
        $this->windowSeconds = $windowSeconds;
    }

    public function check(string $key): bool
    {
        \FoxitiPortal\Security\Auth::startSession();

        $now = time();
        $attempts = $_SESSION['rate_limiter'][$key] ?? [];
        $attempts = array_filter($attempts, fn($t) => ($now - $t) < $this->windowSeconds);

        if (count($attempts) >= $this->limit) {
            return false;
        }

        $attempts[] = $now;
        $_SESSION['rate_limiter'][$key] = $attempts;

        return true;
    }

    public function reset(string $key): void
    {
        \FoxitiPortal\Security\Auth::startSession();
        unset($_SESSION['rate_limiter'][$key]);
    }
}
