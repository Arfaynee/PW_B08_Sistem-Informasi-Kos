<?php
declare(strict_types=1);

/**
 * Fungsi bantu tampilan (view helper) yang dimuat otomatis oleh Composer
 * melalui bagian "autoload.files" pada composer.json.
 */

use KosHub\Core\Csrf;

/** Escape teks agar aman ditampilkan di HTML (mencegah XSS). */
function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Membuat URL halaman, contoh: url('owner-kos', ['edit' => 1]). */
function url(string $page = 'home', array $params = []): string
{
    return 'index.php?' . http_build_query(array_merge(['page' => $page], $params));
}

/** Input hidden berisi token CSRF untuk setiap form POST. */
function csrf_field(): string
{
    return Csrf::field();
}

/** Format angka menjadi rupiah, contoh: Rp 750.000. */
function money(mixed $value): string
{
    return 'Rp ' . number_format((float)$value, 0, ',', '.');
}

/** Memotong teks panjang untuk ringkasan. */
function excerpt(string $text, int $length = 110): string
{
    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($text, 0, $length, '…', 'UTF-8');
    }
    return strlen($text) > $length ? substr($text, 0, $length - 1) . '…' : $text;
}

/** Label status berwarna untuk kamar dan keluhan. */
function status_badge(string $status): string
{
    $class = match (strtolower($status)) {
        'tersedia', 'selesai' => 'success',
        'terisi', 'diproses' => 'warning',
        'perbaikan', 'baru' => 'info',
        default => 'muted',
    };
    return '<span class="badge badge-' . $class . '">' . e(ucfirst($status)) . '</span>';
}
