<?php
declare(strict_types=1);

namespace KosHub\Models;

/** Tabel `keluhan`. Keluhan dikirim penghuni kepada pemilik kos yang ditempatinya. */
final class Keluhan extends Model
{
    public const STATUSES = ['Baru', 'Diproses', 'Selesai'];

    public function create(int $idPenghuni, int $idPemilik, int $idKos, string $isi): void
    {
        $this->execute(
            "INSERT INTO keluhan (id_penghuni, id_pemilik, id_kos, isi_keluhan, tanggal, status)
             VALUES (?, ?, ?, ?, CURDATE(), 'Baru')",
            [$idPenghuni, $idPemilik, $idKos, $isi]
        );
    }

    /** Keluhan yang masuk ke pemilik, urut dari yang belum ditangani. */
    public function forOwner(int $idPemilik, ?int $limit = null): array
    {
        $sql = "SELECT keluhan.*, penghuni.nama_penghuni, penghuni.no_hp,
                       COALESCE(kos.nama_kos, 'Kos terkait') AS nama_kos, kamar.nomor_kamar
                FROM keluhan
                INNER JOIN penghuni ON penghuni.id_penghuni = keluhan.id_penghuni
                LEFT JOIN kos ON kos.id_kos = keluhan.id_kos
                LEFT JOIN kamar ON kamar.id_kamar = penghuni.id_kamar AND kamar.id_kos = keluhan.id_kos
                WHERE keluhan.id_pemilik = ?";
        $sql .= $limit === null
            ? " ORDER BY FIELD(keluhan.status, 'Baru', 'Diproses', 'Selesai'), keluhan.tanggal DESC, keluhan.id_keluhan DESC"
            : ' ORDER BY keluhan.tanggal DESC, keluhan.id_keluhan DESC LIMIT ' . max(1, $limit);
        return $this->fetchAll($sql, [$idPemilik]);
    }

    public function forTenant(int $idPenghuni): array
    {
        return $this->fetchAll(
            'SELECT keluhan.id_keluhan, keluhan.isi_keluhan, keluhan.tanggal, keluhan.status, kos.nama_kos
             FROM keluhan LEFT JOIN kos ON kos.id_kos = keluhan.id_kos
             WHERE keluhan.id_penghuni = ?
             ORDER BY keluhan.tanggal DESC, keluhan.id_keluhan DESC',
            [$idPenghuni]
        );
    }

    public function updateStatusForOwner(int $idKeluhan, int $idPemilik, string $status): bool
    {
        $this->execute('UPDATE keluhan SET status = ? WHERE id_keluhan = ? AND id_pemilik = ?', [$status, $idKeluhan, $idPemilik]);
        return $this->fetchCount('SELECT COUNT(*) FROM keluhan WHERE id_keluhan = ? AND id_pemilik = ?', [$idKeluhan, $idPemilik]) > 0;
    }

    public function countByOwner(int $idPemilik): int
    {
        return $this->fetchCount('SELECT COUNT(*) FROM keluhan WHERE id_pemilik = ?', [$idPemilik]);
    }

    public function countByTenant(int $idPenghuni): int
    {
        return $this->fetchCount('SELECT COUNT(*) FROM keluhan WHERE id_penghuni = ?', [$idPenghuni]);
    }

    public function count(): int
    {
        return $this->fetchCount('SELECT COUNT(*) FROM keluhan');
    }
}
