<?php
declare(strict_types=1);

namespace KosHub\Controllers;

use KosHub\Core\Auth;
use KosHub\Core\Request;
use KosHub\Models\Kamar;
use KosHub\Models\Kos;
use KosHub\Services\FotoKosUploader;

/** Pemilik Kos: tambah, ubah, dan hapus informasi kos miliknya sendiri. */
final class KosController extends Controller
{
    public function store(): never
    {
        [$name, $address, $description] = $this->input();
        $photo = (new FotoKosUploader())->upload(Request::file('foto_kos'));
        (new Kos($this->db))->create(Auth::id(), $name, $address, $description, $photo);
        $this->success('Data kos berhasil ditambahkan.', 'owner-kos');
    }

    public function update(): never
    {
        $id = Request::postInt('id_kos');
        [$name, $address, $description] = $this->input();
        $kos = new Kos($this->db);
        $existing = $kos->findForOwner($id, Auth::id());
        $this->ensure($existing !== null, 'Kos tidak ditemukan atau bukan milik akun ini.');

        $photo = (new FotoKosUploader())->upload(Request::file('foto_kos')) ?? ($existing['foto_kos'] ?? null);
        $kos->update($id, Auth::id(), $name, $address, $description, $photo);
        $this->success('Informasi kos berhasil diperbarui.', 'owner-kos');
    }

    public function destroy(): never
    {
        $id = Request::postInt('id_kos');
        $kos = new Kos($this->db);
        $this->ensure($kos->findForOwner($id, Auth::id()) !== null, 'Kos tidak ditemukan.');
        $this->ensure(
            (new Kamar($this->db))->countByKos($id) === 0,
            'Kos tidak dapat dihapus karena masih memiliki data kamar. Hapus kamar terlebih dahulu.'
        );
        $kos->delete($id, Auth::id());
        $this->success('Data kos berhasil dihapus.', 'owner-kos');
    }

    private function input(): array
    {
        $name = Request::post('nama_kos');
        $address = Request::post('alamat');
        $description = Request::post('deskripsi');
        $this->ensure($name !== '' && $address !== '', 'Nama kos dan alamat wajib diisi.');
        $this->ensure(mb_strlen($name) <= 120, 'Nama kos maksimal 120 karakter.');
        return [$name, $address, $description];
    }
}
