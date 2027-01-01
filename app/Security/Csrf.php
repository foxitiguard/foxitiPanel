<?php
declare(strict_types=1);

namespace FoxitiPortal\Security;

final class Csrf
{
    public static function token(): string
    {
        \FoxitiPortal\Security\Auth::startSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verify(?string $token): bool
    {
        \FoxitiPortal\Security\Auth::startSession();
        return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}