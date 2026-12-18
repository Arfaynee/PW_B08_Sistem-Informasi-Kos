<?php
declare(strict_types=1);

namespace KosHub\Core;

/**
 * Perlindungan CSRF: setiap form POST wajib membawa token dari session.
 */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(self::token()) . '">';
    }

    public static function verify(): void
    {
        $sent = (string)($_POST['csrf_token'] ?? '');
        $saved = (string)($_SESSION['csrf_token'] ?? '');
        if ($sent === '' || $saved === '' || !hash_equals($saved, $sent)) {
            http_response_code(419);
            exit('Sesi formulir tidak valid atau sudah kedaluwarsa. Silakan kembali dan coba lagi.');
        }
    }
}
