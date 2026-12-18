<?php
declare(strict_types=1);

namespace KosHub\Models;

/** Tabel `kamar`. Satu kos memiliki banyak kamar. */
final class Kamar extends Model
{
    /** Status yang boleh diatur manual oleh pemilik. Status "terisi" diatur otomatis saat penghuni ditempatkan. */
    public const MANUAL_STATUSES = ['tersedia', 'perbaikan'];

    /** Seluruh kamar milik pemilik beserta nama penghuninya (jika ada). */
    public function forOwner(int $idPemilik): array
    {
        return $this->fetchAll(
            'SELECT kamar.*, kos.nama_kos, penghuni.nama_penghuni
             FROM kamar
             INNER JOIN kos ON kos.id_kos = kamar.id_kos
             LEFT JOIN penghuni ON penghuni.id_kamar = kamar.id_kamar
             WHERE kos.id_pemilik = ?
             ORDER BY kos.nama_kos, kamar.nomor_kamar',
            [$idPemilik]
        );
    }

    /** Mengambil kamar hanya jika berada di kos milik pemilik tersebut. */
    public function findForOwner(int $idKamar, int $idPemilik): ?array
    {
        return $this->fetchOne(
            'SELECT kamar.*, kos.nama_kos, kos.id_pemilik
             FROM kamar INNER JOIN kos ON kos.id_kos = kamar.id_kos
             WHERE kamar.id_kamar = ? AND kos.id_pemilik = ?',
            [$idKamar, $idPemilik]
        );
    }

    /** Kamar kosong milik pemilik yang dapat ditempati penghuni baru. */
    public function availableForOwner(int $idPemilik): array
    {
        return $this->fetchAll(
            "SELECT kamar.id_kamar, kamar.nomor_kamar, kamar.harga, kos.nama_kos
             FROM kamar INNER JOIN kos ON kos.id_kos = kamar.id_kos
             WHERE kos.id_pemilik = ? AND kamar.status = 'tersedia'
               AND NOT EXISTS (SELECT 1 FROM penghuni WHERE penghuni.id_kamar = kamar.id_kamar)
             ORDER BY kos.nama_kos, kamar.nomor_kamar",
            [$idPemilik]
        );
    }

    /** Daftar kamar seluruh kos, dikelompokkan per id_kos (untuk informasi kamar penghuni). */
    public function groupedByKos(): array
    {
        $rows = $this->fetchAll('SELECT id_kamar, id_kos, nomor_kamar, harga, status FROM kamar ORDER BY nomor_kamar');
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[(int)$row['id_kos']][] = $row;
        }
        return $grouped;
    }

    public function create(int $idKos, string $nomor, float $harga, string $status): void
    {
        $this->execute(
            'INSERT INTO kamar (id_kos, nomor_kamar, harga, status) VALUES (?, ?, ?, ?)',
            [$idKos, $nomor, $harga, $status]
        );
    }

    public function updateDetails(int $idKamar, string $nomor, float $harga): void
    {
        $this->execute('UPDATE kamar SET nomor_kamar = ?, harga = ? WHERE id_kamar = ?', [$nomor, $harga, $idKamar]);
    }

    public function setStatus(int $idKamar, string $status): void
    {
        $this->execute('UPDATE kamar SET status = ? WHERE id_kamar = ?', [$status, $idKamar]);
    }

    public function delete(int $idKamar): void
    {
        $this->execute('DELETE FROM kamar WHERE id_kamar = ?', [$idKamar]);
    }

    public function hasResident(int $idKamar): bool
    {
        return $this->fetchCount('SELECT COUNT(*) FROM penghuni WHERE id_kamar = ?', [$idKamar]) > 0;
    }

    public function countByKos(int $idKos): int
    {
        return $this->fetchCount('SELECT COUNT(*) FROM kamar WHERE id_kos = ?', [$idKos]);
    }

    public function countByOwner(int $idPemilik): int
    {
        return $this->fetchCount(
            'SELECT COUNT(*) FROM kamar INNER JOIN kos ON kos.id_kos = kamar.id_kos WHERE kos.id_pemilik = ?',
            [$idPemilik]
        );
    }

    public function count(): int
    {
        return $this->fetchCount('SELECT COUNT(*) FROM kamar');
    }

    public function countAvailable(): int
    {
        return $this->fetchCount("SELECT COUNT(*) FROM kamar WHERE status = 'tersedia'");
    }
}
