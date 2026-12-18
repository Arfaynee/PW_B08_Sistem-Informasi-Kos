<?php
declare(strict_types=1);

namespace KosHub\Core;

use RuntimeException;

/**
 * Exception untuk kesalahan yang pesannya aman ditampilkan ke pengguna
 * (misalnya validasi form). Kesalahan lain ditampilkan sebagai pesan umum.
 */
final class AppException extends RuntimeException
{
}
