<?php
declare(strict_types=1);

namespace KosHub\Core;

/**
 * Mengarahkan pengguna ke halaman lain (pola Post/Redirect/Get).
 */
final class Response
{
    public static function redirect(string $page = 'home', array $params = []): never
    {
        header('Location: ' . url($page, $params));
        exit;
    }
}
