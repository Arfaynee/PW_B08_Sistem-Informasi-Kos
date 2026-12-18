<?php
declare(strict_types=1);

namespace KosHub\Models;

/** Tabel `kos`. Satu pemilik dapat memiliki banyak kos. */
final class Kos extends Model
{
    /** Query dasar katalog kos beserta pemilik dan ringkasan kamar. */
    private const CATALOG_SQL = "SELECT kos.id_kos, kos.nama_kos, kos.alamat, kos.deskripsi, kos.foto_kos,
            pemilik_kos.nama_pemilik, pemilik_kos.no_hp AS hp_pemilik,
            COUNT(kamar.id_kamar) AS jumlah_kamar,
            COALESCE(SUM(CASE WHEN kamar.status = 'tersedia' THEN 1 ELSE 0 END), 0) AS kamar_tersedia
        FROM kos
        INNER JOIN pemilik_kos ON pemilik_kos.id_pemilik = kos.id_pemilik
        LEFT JOIN kamar ON kamar.id_kos = kos.id_kos
        GROUP BY kos.id_kos, kos.nama_kos, kos.alamat, kos.deskripsi, kos.foto_kos,
                 pemilik_kos.nama_pemilik, pemilik_kos.no_hp";

    /** Semua kos (untuk beranda, katalog penghuni, dan pemantauan admin). */
    public function catalog(): array
    {
        return $this->fetchAll(self::CATALOG_SQL . ' ORDER BY kos.nama_kos');
    }

    /** Kos yang terakhir didaftarkan (dashboard admin). */
    public function latest(int $limit = 5): array
    {
        return $this->fetchAll(self::CATALOG_SQL . ' ORDER BY kos.id_kos DESC LIMIT ' . max(1, $limit));
    }

    public function forOwner(int $idPemilik): array
    {
        return $this->fetchAll('SELECT * FROM kos WHERE id_pemilik = ? ORDER BY nama_kos', [$idPemilik]);
    }

    /** Mengambil kos hanya jika dimiliki oleh pemilik tersebut. */
    public function findForOwner(int $idKos, int $idPemilik): ?array
    {
        return $this->fetchOne('SELECT * FROM kos WHERE id_kos = ? AND id_pemilik = ?', [$idKos, $idPemilik]);
    }

    public function create(int $idPemilik, string $nama, string $alamat, string $deskripsi, ?string $foto): void
    {
        $this->execute(
            'INSERT INTO kos (id_pemilik, nama_kos, alamat, deskripsi, foto_kos) VALUES (?, ?, ?, ?, ?)',
            [$idPemilik, $nama, $alamat, $deskripsi, $foto]
        );
    }

    public function update(int $idKos, int $idPemilik, string $nama, string $alamat, string $deskripsi, ?string $foto): void
    {
        $this->execute(
            'UPDATE kos SET nama_kos = ?, alamat = ?, deskripsi = ?, foto_kos = ? WHERE id_kos = ? AND id_pemilik = ?',
            [$nama, $alamat, $deskripsi, $foto, $idKos, $idPemilik]
        );
    }

    public function delete(int $idKos, int $idPemilik): void
    {
        $this->execute('DELETE FROM kos WHERE id_kos = ? AND id_pemilik = ?', [$idKos, $idPemilik]);
    }

    public function countByOwner(int $idPemilik): int
    {
        return $this->fetchCount('SELECT COUNT(*) FROM kos WHERE id_pemilik = ?', [$idPemilik]);
    }

    public function count(): int
    {
        return $this->fetchCount('SELECT COUNT(*) FROM kos');
    }
}
