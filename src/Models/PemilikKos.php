<?php
declare(strict_types=1);

namespace KosHub\Models;

/** Tabel `pemilik_kos`. */
final class PemilikKos extends Model
{
    public function findByUsername(string $username): ?array
    {
        return $this->fetchOne(
            'SELECT id_pemilik AS id, nama_pemilik AS nama, username, password FROM pemilik_kos WHERE username = ? LIMIT 1',
            [$username]
        );
    }

    public function create(string $nama, string $username, string $password, string $noHp): void
    {
        $this->execute(
            'INSERT INTO pemilik_kos (nama_pemilik, username, password, no_hp) VALUES (?, ?, ?, ?)',
            [$nama, $username, password_hash($password, PASSWORD_DEFAULT), $noHp]
        );
    }

    public function all(): array
    {
        return $this->fetchAll('SELECT id_pemilik, nama_pemilik, username, no_hp FROM pemilik_kos ORDER BY nama_pemilik');
    }

    public function exists(int $id): bool
    {
        return $this->fetchCount('SELECT COUNT(*) FROM pemilik_kos WHERE id_pemilik = ?', [$id]) > 0;
    }

    public function update(int $id, string $nama, string $noHp): void
    {
        $this->execute('UPDATE pemilik_kos SET nama_pemilik = ?, no_hp = ? WHERE id_pemilik = ?', [$nama, $noHp, $id]);
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM pemilik_kos WHERE id_pemilik = ?', [$id]);
    }

    public function count(): int
    {
        return $this->fetchCount('SELECT COUNT(*) FROM pemilik_kos');
    }
}
