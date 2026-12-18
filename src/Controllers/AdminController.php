<?php
declare(strict_types=1);

namespace KosHub\Controllers;

use KosHub\Core\Request;
use KosHub\Models\Kamar;
use KosHub\Models\Kos;
use KosHub\Models\Keluhan;
use KosHub\Models\PemilikKos;
use KosHub\Models\Penghuni;

/** Admin/Pemilik Web: mengelola akun Pemilik Kos dan Penghuni. */
final class AdminController extends Controller
{
    public function updateOwner(): never
    {
        $id = Request::postInt('id_pemilik');
        $name = Request::post('nama_pemilik');
        $phone = Request::post('no_hp');
        $pemilik = new PemilikKos($this->db);
        $this->ensure($name !== '' && $this->validPhone($phone), 'Nama dan nomor HP pemilik yang valid wajib diisi.');
        $this->ensure($pemilik->exists($id), 'Pemilik kos tidak ditemukan.');

        $pemilik->update($id, $name, $phone);
        $this->success('Data pemilik kos berhasil diperbarui.', 'admin-users');
    }

    public function deleteOwner(): never
    {
        $id = Request::postInt('id_pemilik');
        $this->ensure(
            (new Kos($this->db))->countByOwner($id) === 0,
            'Pemilik masih mempunyai data kos. Data kos harus dihapus terlebih dahulu.'
        );
        $this->ensure(
            (new Keluhan($this->db))->countByOwner($id) === 0,
            'Pemilik memiliki riwayat keluhan. Akun tidak dihapus agar riwayat tetap tersimpan.'
        );
        (new PemilikKos($this->db))->delete($id);
        $this->success('Akun pemilik kos berhasil dihapus.', 'admin-users');
    }

    public function updateTenant(): never
    {
        $id = Request::postInt('id_penghuni');
        $name = Request::post('nama_penghuni');
        $phone = Request::post('no_hp');
        $penghuni = new Penghuni($this->db);
        $this->ensure($name !== '' && $this->validPhone($phone), 'Nama dan nomor HP penghuni yang valid wajib diisi.');
        $this->ensure($penghuni->find($id) !== null, 'Penghuni tidak ditemukan.');

        $penghuni->update($id, $name, $phone);
        $this->success('Data penghuni berhasil diperbarui.', 'admin-users');
    }

    public function deleteTenant(): never
    {
        $id = Request::postInt('id_penghuni');
        $penghuni = new Penghuni($this->db);
        $tenant = $penghuni->find($id);
        $this->ensure($tenant !== null, 'Penghuni tidak ditemukan.');
        $this->ensure(
            (new Keluhan($this->db))->countByTenant($id) === 0,
            'Penghuni memiliki riwayat keluhan. Data tidak dihapus agar riwayat tetap tersimpan.'
        );

        $this->db->beginTransaction();
        $penghuni->delete($id);
        if (!empty($tenant['id_kamar'])) {
            (new Kamar($this->db))->setStatus((int)$tenant['id_kamar'], 'tersedia');
        }
        $this->db->commit();
        $this->success('Akun penghuni berhasil dihapus.', 'admin-users');
    }
}
