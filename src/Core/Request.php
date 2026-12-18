<?php
declare(strict_types=1);

namespace KosHub\Core;

/**
 * Pembungkus sederhana untuk membaca data $_GET, $_POST, dan $_FILES.
 */
final class Request
{
    public static function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    /** Nilai POST yang sudah di-trim. */
    public static function post(string $key): string
    {
        return trim((string)($_POST[$key] ?? ''));
    }

    /** Nilai POST tanpa trim (untuk password). */
    public static function raw(string $key): string
    {
        return (string)($_POST[$key] ?? '');
    }

    public static function postInt(string $key): int
    {
        return (int)($_POST[$key] ?? 0);
    }

    public static function queryInt(string $key): int
    {
        return (int)($_GET[$key] ?? 0);
    }

    public static function query(string $key, string $default = ''): string
    {
        return (string)($_GET[$key] ?? $default);
    }

    public static function file(string $key): ?array
    {
        $file = $_FILES[$key] ?? null;
        return is_array($file) ? $file : null;
    }
}
