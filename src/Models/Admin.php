<?php
declare(strict_types=1);

namespace KosHub\Models;

/** Tabel `admin` (Admin/Pemilik Web). */
final class Admin extends Model
{
    public function findByUsername(string $username): ?array
    {
        return $this->fetchOne(
            'SELECT id_admin AS id, nama_admin AS nama, username, password FROM admin WHERE username = ? LIMIT 1',
            [$username]
        );
    }
}
