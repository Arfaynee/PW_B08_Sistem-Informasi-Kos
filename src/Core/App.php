<?php
declare(strict_types=1);

namespace KosHub\Core;

use Throwable;

/**
 * Titik awal aplikasi: menyiapkan session dan database, memproses form POST,
 * menentukan halaman, lalu menampilkan layout.
 */
final class App
{
    public function run(): void
    {
        date_default_timezone_set('Asia/Jakarta');
        Session::start();

        try {
            $pdo = Database::connection();
        } catch (Throwable $error) {
            http_response_code(503);
            $dbMessage = 'Website belum dapat terhubung ke MySQL. Pastikan MySQL XAMPP aktif, database sudah di-import, dan konfigurasi config/database.php benar.';
            $details = $error->getMessage();
            include dirname(__DIR__, 2) . '/views/database-error.php';
            return;
        }

        if (Request::isPost()) {
            (new ActionDispatcher($pdo))->handle();
        }

        $page = Router::resolve();
        $user = Auth::user();
        $flashMessage = Flash::take();
        $pageFile = Router::viewFile($page);
        include dirname(__DIR__, 2) . '/views/layout.php';
    }
}
