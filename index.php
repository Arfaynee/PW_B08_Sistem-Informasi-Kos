<?php
declare(strict_types=1);

/**
 * KosHub - Sistem Informasi Manajemen Kos Berbasis Web
 * Front controller: semua halaman dibuka melalui index.php?page=...
 * Class PHP dimuat otomatis oleh autoloader Composer (PSR-4, namespace KosHub\).
 */

$autoload = __DIR__ . '/vendor/autoload.php';
if (!is_file($autoload)) {
    http_response_code(500);
    exit('Autoloader Composer belum tersedia. Jalankan perintah "composer install" di folder project ini.');
}
require $autoload;

(new KosHub\Core\App())->run();
