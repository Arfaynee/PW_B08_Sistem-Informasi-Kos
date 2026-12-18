<?php
declare(strict_types=1);

namespace KosHub\Controllers;

use KosHub\Core\Auth;
use KosHub\Core\Request;
use KosHub\Core\Response;
use KosHub\Models\Admin;
use KosHub\Models\PemilikKos;
use KosHub\Models\Penghuni;

/** Login, logout, dan registrasi Pemilik Kos maupun Penghuni. */
final class AuthController extends Controller
{
    public function login(): never
    {
        $role = Request::post('role');
        $username = Request::post('username');
        $password = Request::raw('password');
        $this->ensure(
            in_array($role, Auth::ROLES, true) && $username !== '' && $password !== '',
            'Pilih jenis akun dan isi username serta password.'
        );

        $model = match ($role) {
            'admin' => new Admin($this->db),
            'owner' => new PemilikKos($this->db),
            'tenant' => new Penghuni($this->db),
        };
        $account = $model->findByUsername($username);
        $this->ensure(
            $account !== null && password_verify($password, $account['password']),
            'Username, password, atau jenis akun tidak sesuai.'
        );

        Auth::login($account, $role);
        $this->success('Login berhasil. Selamat datang, ' . $account['nama'] . '.', Auth::dashboardPage());
    }

    public function logout(): never
    {
        Auth::logout();
        Response::redirect('home');
    }

    public function registerOwner(): never
    {
        [$name, $username, $phone, $password] = $this->registrationInput('nama_pemilik');
        (new PemilikKos($this->db))->create($name, $username, $password, $phone);
        $this->success(
            'Akun pemilik berhasil dibuat. Silakan login, lalu tambahkan kos melalui menu Data Kos.',
            'login',
            ['role' => 'owner']
        );
    }

    public function registerTenant(): never
    {
        [$name, $username, $phone, $password] = $this->registrationInput('nama_penghuni');
        $penghuni = new Penghuni($this->db);
        $this->ensure(!$penghuni->usernameExists($username), 'Username sudah digunakan. Silakan pilih username lain.');
        $penghuni->create($name, $username, $password, $phone);
        $this->success(
            'Akun penghuni berhasil dibuat. Silakan login untuk melihat informasi kos dan kamar.',
            'login',
            ['role' => 'tenant']
        );
    }

    /** Validasi field registrasi yang sama untuk pemilik dan penghuni. */
    private function registrationInput(string $nameField): array
    {
        $name = Request::post($nameField);
        $username = Request::post('username');
        $phone = Request::post('no_hp');
        $password = Request::raw('password');

        $this->ensure(
            $name !== '' && $username !== '' && $phone !== '' && strlen($password) >= 8,
            'Lengkapi nama lengkap, username, nomor HP, dan password minimal 8 karakter.'
        );
        $this->ensure(
            $this->validUsername($username),
            'Username harus 4–50 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.'
        );
        $this->ensure($this->validPhone($phone), 'Nomor HP hanya boleh berisi angka (8–20 digit).');

        return [$name, $username, $phone, $password];
    }
}
