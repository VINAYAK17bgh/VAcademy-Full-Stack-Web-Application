<?php

declare(strict_types=1);

class Auth
{
    public static function user(): ?array
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user !== null ? (int)($user['id'] ?? 0) : null;
    }

    public static function isAdmin(): bool
    {
        $user = self::user();
        $role = $user['role'] ?? null;
        return $role === 'admin' || $role === 'super_admin';
    }
}
