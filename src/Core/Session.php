<?php
declare(strict_types=1);

namespace KosHub\Core;

/**
 * Memulai session aplikasi dengan nama cookie khusus KosHub.
 */
final class Session
{
    public static function start(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_name('KOSHUB_SESSION');
            session_start();
        }
    }
}
