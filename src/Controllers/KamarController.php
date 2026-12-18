<?php
declare(strict_types=1);

namespace KosHub\Controllers;

use KosHub\Core\Auth;
use KosHub\Core\Request;
use KosHub\Models\Kamar;
use KosHub\Models\Kos;

/** Pemilik Kos: tambah, ubah, ubah status, dan hapus kamar. */
final class KamarController extends Controller
{
    public function store(): never
    {
        $kosId = Request::postInt('id_kos');
        [$number, $price] = $this->input();
        $status = Request::post('status') ?: 'tersedia';
        $this->ensure((new Kos($this->db))->findForOwner($kosId, Auth::id()) !== null, 'Pilih kos milik akun kamu.');
        $this->ensure(in_array($status, Kamar::MANUAL_STATUSES, true), 'Status kamar tidak valid.');

        (new Kamar($this->db))->create($kosId, $number, $price, $status);
        $this->success('Kamar berhasil ditambahkan.', 'owner-rooms');
    }

    public function update(): never
    {
        $roomId = Request::postInt('id_kamar');
        [$number, $price] = $this->input();
        $kamar = new Kamar($this->db);
        $this->ensure($kamar->findForOwner($roomId, Auth::id()) !== null, 'Kamar tidak ditemukan.');

        $kamar->updateDetails($roomId, $number, $price);
        $this->success('Data kamar berhasil diperbarui.', 'owner-rooms');
    }

    public function updateStatus(): never
    {
        $roomId = Request::postInt('id_kamar');
        $status = Request::post('status');
        $kamar = new Kamar($this->db);
        $this->ensure(in_array($status, Kamar::MANUAL_STATUSES, true), 'Status kamar tidak valid.');
        $this->ensure($kamar->findForOwner($roomId, Auth::id()) !== null, 'Kamar tidak ditemukan.');
        $this->ensure(
            !$kamar->hasResident($roomId),
            'Kamar masih ditempati penghuni. Lakukan check-out penghuni terlebih dahulu.'
        );

        $kamar->setStatus($roomId, $status);
        $this->success('Status kamar berhasil diperbarui.', 'owner-rooms');
    }

    public function destroy(): never
    {
        $roomId = Request::postInt('id_kamar');
        $kamar = new Kamar($this->db);
        $this->ensure($kamar->findForOwner($roomId, Auth::id()) !== null, 'Kamar tidak ditemukan.');
        $this->ensure(!$kamar->hasResident($roomId), 'Kamar tidak dapat dihapus karena masih ditempati penghuni.');

        $kamar->delete($roomId);
        $this->success('Kamar berhasil dihapus.', 'owner-rooms');
    }

    private function input(): array
    {
        $number = Request::post('nomor_kamar');
        $price = (float)Request::post('harga');
        $this->ensure(
            $number !== '' && (bool)preg_match('/^[A-Za-z0-9 -]{1,30}$/', $number),
            'Nomor kamar wajib diisi, maksimal 30 karakter (huruf, angka, spasi, atau tanda hubung).'
        );
        $this->ensure($price > 0, 'Harga kamar harus lebih besar dari nol.');
        return [$number, $price];
    }
}
