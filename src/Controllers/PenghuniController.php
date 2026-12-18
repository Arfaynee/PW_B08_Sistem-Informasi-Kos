<?php
declare(strict_types=1);

namespace KosHub\Controllers;

use KosHub\Core\Auth;
use KosHub\Core\Request;
use KosHub\Models\Kamar;
use KosHub\Models\Penghuni;

/**
 * Pemilik Kos: menempatkan penghuni ke kamar, memperbarui data, dan check-out.
 */
final class PenghuniController extends Controller
{
    /** Menempatkan akun penghuni (dicari dari username) ke kamar kosong milik pemilik. */
    public function assign(): never
    {
        $username = Request::post('username');
        $roomId = Request::postInt('id_kamar');
        $penghuni = new Penghuni($this->db);
        $kamar = new Kamar($this->db);

        $this->ensure($username !== '' && $roomId > 0, 'Isi username penghuni dan pilih kamar.');
        $account = $penghuni->findByUsername($username);
        $this->ensure($account !== null, 'Akun penghuni dengan username tersebut tidak ditemukan.');
        $tenant = $penghuni->find((int)$account['id']);
        $this->ensure(empty($tenant['id_kamar']), 'Penghuni tersebut sudah menempati kamar lain.');

        $room = $kamar->findForOwner($roomId, Auth::id());
        $this->ensure($room !== null, 'Kamar tidak ditemukan atau bukan milik akun ini.');
        $this->ensure($room['status'] === 'tersedia' && !$kamar->hasResident($roomId), 'Kamar tersebut tidak tersedia.');

        $this->db->beginTransaction();
        $penghuni->assignRoom((int)$tenant['id_penghuni'], $roomId, Auth::id());
        $kamar->setStatus($roomId, 'terisi');
        $this->db->commit();

        $this->success(
            $tenant['nama_penghuni'] . ' berhasil ditempatkan di ' . $room['nama_kos'] . ' kamar ' . $room['nomor_kamar'] . '.',
            'owner-residents'
        );
    }

    public function update(): never
    {
        $id = Request::postInt('id_penghuni');
        $name = Request::post('nama_penghuni');
        $phone = Request::post('no_hp');
        $penghuni = new Penghuni($this->db);
        $this->ensure($name !== '' && $this->validPhone($phone), 'Nama penghuni dan nomor HP yang valid wajib diisi.');
        $this->ensure($penghuni->findForOwner($id, Auth::id()) !== null, 'Data penghuni tidak ditemukan.');

        $penghuni->update($id, $name, $phone);
        $this->success('Data penghuni berhasil diperbarui.', 'owner-residents');
    }

    /** Check-out: penghuni keluar dari kamar, akun dan riwayat keluhan tetap tersimpan. */
    public function checkout(): never
    {
        $id = Request::postInt('id_penghuni');
        $penghuni = new Penghuni($this->db);
        $tenant = $penghuni->findForOwner($id, Auth::id());
        $this->ensure($tenant !== null, 'Penghuni tidak ditemukan.');

        $this->db->beginTransaction();
        $penghuni->releaseRoom($id);
        if (!empty($tenant['id_kamar'])) {
            (new Kamar($this->db))->setStatus((int)$tenant['id_kamar'], 'tersedia');
        }
        $this->db->commit();

        $this->success('Penghuni berhasil check-out dan kamar kembali tersedia.', 'owner-residents');
    }
}
