<?php
declare(strict_types=1);

namespace KosHub\Controllers;

use KosHub\Core\Auth;
use KosHub\Core\Request;
use KosHub\Models\Keluhan;
use KosHub\Models\Penghuni;

/** Penghuni mengajukan keluhan; Pemilik Kos menangani dan memperbarui statusnya. */
final class KeluhanController extends Controller
{
    public function store(): never
    {
        $text = Request::post('isi_keluhan');
        $length = mb_strlen($text, 'UTF-8');
        $this->ensure($length >= 10 && $length <= 2000, 'Keluhan harus 10–2.000 karakter agar mudah dipahami.');

        // Keluhan otomatis ditujukan ke pemilik kos yang kamarnya sedang ditempati penghuni.
        $room = (new Penghuni($this->db))->currentRoom(Auth::id());
        $this->ensure(
            $room !== null,
            'Kamu belum menempati kamar. Keluhan dapat dikirim setelah pemilik kos menempatkanmu di kamar.'
        );

        (new Keluhan($this->db))->create(Auth::id(), (int)$room['id_pemilik'], (int)$room['id_kos'], $text);
        $this->success('Keluhan berhasil dikirim kepada pemilik ' . $room['nama_kos'] . '.', 'tenant-complaints');
    }

    public function updateStatus(): never
    {
        $id = Request::postInt('id_keluhan');
        $status = Request::post('status');
        $this->ensure(in_array($status, Keluhan::STATUSES, true), 'Status keluhan tidak valid.');
        $this->ensure(
            (new Keluhan($this->db))->updateStatusForOwner($id, Auth::id(), $status),
            'Keluhan tidak ditemukan.'
        );
        $this->success('Status keluhan berhasil diperbarui.', 'owner-complaints');
    }
}
