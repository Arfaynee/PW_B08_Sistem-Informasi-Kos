<?php
declare(strict_types=1);

namespace KosHub\Controllers;

use KosHub\Core\AppException;
use KosHub\Core\Flash;
use KosHub\Core\Response;
use PDO;

/**
 * Class dasar controller. Controller menerima data form, memvalidasi,
 * memanggil model, lalu mengarahkan kembali ke halaman (Post/Redirect/Get).
 */
abstract class Controller
{
    public function __construct(protected PDO $db)
    {
    }

    protected function success(string $message, string $page, array $params = []): never
    {
        Flash::set('success', $message);
        Response::redirect($page, $params);
    }

    /** Lempar AppException jika kondisi tidak terpenuhi. */
    protected function ensure(bool $condition, string $message): void
    {
        if (!$condition) {
            throw new AppException($message);
        }
    }

    protected function validUsername(string $username): bool
    {
        return (bool)preg_match('/^[a-zA-Z0-9_.-]{4,50}$/', $username);
    }

    protected function validPhone(string $phone): bool
    {
        return (bool)preg_match('/^[0-9+ -]{8,20}$/', $phone);
    }
}
