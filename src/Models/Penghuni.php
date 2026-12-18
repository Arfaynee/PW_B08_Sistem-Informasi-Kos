<?php
declare(strict_types=1);

namespace KosHub\Models;

/**
 * Tabel `penghuni`. Akun penghuni dibuat tanpa kamar (id_kamar NULL),
 * lalu pemilik kos menempatkannya ke kamar melalui menu Data Penghuni.
 */
final class Penghuni extends Model
{
    public function findByUsername(string $username): ?array
    {
        return $this->fetchOne(
            'SELECT id_penghuni AS id, nama_penghuni AS nama, username, password FROM penghuni WHERE username = ? LIMIT 1',
            [$username]
        );
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM penghuni WHERE id_penghuni = ?', [$id]);
    }

    /** Data kamar dan kos yang sedang ditempati penghuni (null jika belum menempati kamar). */
    public function currentRoom(int $idPenghuni): ?array
    {
        return $this->fetchOne(
            'SELECT kamar.id_kamar, kamar.nomor_kamar, kamar.harga, kos.id_kos, kos.nama_kos, kos.alamat,
                    kos.id_pemilik, pemilik_kos.nama_pemilik, pemilik_kos.no_hp AS hp_pemilik
             FROM penghuni
             INNER JOIN kamar ON kamar.id_kamar = penghuni.id_kamar
             INNER JOIN kos ON kos.id_kos = kamar.id_kos
             INNER JOIN pemilik_kos ON pemilik_kos.id_pemilik = kos.id_pemilik
             WHERE penghuni.id_penghuni = ?',
            [$idPenghuni]
        );
    }

    public function usernameExists(string $username): bool
    {
        return $this->fetchCount('SELECT COUNT(*) FROM penghuni WHERE username = ?', [$username]) > 0;
    }

    public function create(string $nama, string $username, string $password, string $noHp): void
    {
        $this->execute(
            'INSERT INTO penghuni (nama_penghuni, username, password, no_hp) VALUES (?, ?, ?, ?)',
            [$nama, $username, password_hash($password, PASSWORD_DEFAULT), $noHp]
        );
    }

    /** Semua penghuni beserta kamar (untuk admin). */
    public function allWithRoom(): array
    {
        return $this->fetchAll(
            'SELECT penghuni.id_penghuni, penghuni.nama_penghuni, penghuni.username, penghuni.no_hp,
                    kamar.nomor_kamar, kos.nama_kos
             FROM penghuni
             LEFT JOIN kamar ON kamar.id_kamar = penghuni.id_kamar
             LEFT JOIN kos ON kos.id_kos = kamar.id_kos
             ORDER BY penghuni.nama_penghuni'
        );
    }

    /** Penghuni yang menempati kamar di kos milik pemilik. */
    public function forOwner(int $idPemilik): array
    {
        return $this->fetchAll(
            'SELECT penghuni.*, kamar.nomor_kamar, kos.nama_kos
             FROM penghuni
             INNER JOIN kamar ON kamar.id_kamar = penghuni.id_kamar
             INNER JOIN kos ON kos.id_kos = kamar.id_kos AND kos.id_pemilik = penghuni.id_pemilik
             WHERE penghuni.id_pemilik = ?
             ORDER BY penghuni.nama_penghuni',
            [$idPemilik]
        );
    }

    public function findForOwner(int $idPenghuni, int $idPemilik): ?array
    {
        return $this->fetchOne('SELECT * FROM penghuni WHERE id_penghuni = ? AND id_pemilik = ?', [$idPenghuni, $idPemilik]);
    }

    /** Menempatkan penghuni ke kamar dan menghubungkannya dengan pemilik kos. */
    public function assignRoom(int $idPenghuni, int $idKamar, int $idPemilik): void
    {
        $this->execute(
            'UPDATE penghuni SET id_kamar = ?, id_pemilik = ? WHERE id_penghuni = ?',
            [$idKamar, $idPemilik, $idPenghuni]
        );
    }

    /** Check-out: melepas penghuni dari kamar tanpa menghapus akun dan riwayat keluhannya. */
    public function releaseRoom(int $idPenghuni): void
    {
        $this->execute('UPDATE penghuni SET id_kamar = NULL, id_pemilik = NULL WHERE id_penghuni = ?', [$idPenghuni]);
    }

    public function update(int $idPenghuni, string $nama, string $noHp): void
    {
        $this->execute('UPDATE penghuni SET nama_penghuni = ?, no_hp = ? WHERE id_penghuni = ?', [$nama, $noHp, $idPenghuni]);
    }

    public function delete(int $idPenghuni): void
    {
        $this->execute('DELETE FROM penghuni WHERE id_penghuni = ?', [$idPenghuni]);
    }

    public function countByOwner(int $idPemilik): int
    {
        return $this->fetchCount('SELECT COUNT(*) FROM penghuni WHERE id_pemilik = ? AND id_kamar IS NOT NULL', [$idPemilik]);
    }

    public function count(): int
    {
        return $this->fetchCount('SELECT COUNT(*) FROM penghuni');
    }
}
