<?php
declare(strict_types=1);

namespace KosHub\Core;

/**
 * Pesan notifikasi satu kali tampil (flash message) yang disimpan di session.
 */
final class Flash
{
    public static function set(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public static function take(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return is_array($flash) ? $flash : null;
    }
}
