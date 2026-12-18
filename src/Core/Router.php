<?php
declare(strict_types=1);

namespace KosHub\Core;

/**
 * Menentukan halaman yang dibuka dari parameter ?page= serta memeriksa hak akses peran.
 */
final class Router
{
    private const PUBLIC_PAGES = ['home', 'login', 'register-owner', 'register-tenant'];

    private const ROLE_PAGES = [
        'admin-dashboard' => 'admin', 'admin-users' => 'admin', 'admin-kos' => 'admin',
        'owner-dashboard' => 'owner', 'owner-kos' => 'owner', 'owner-rooms' => 'owner',
        'owner-residents' => 'owner', 'owner-complaints' => 'owner',
        'tenant-dashboard' => 'tenant', 'tenant-kos' => 'tenant', 'tenant-complaints' => 'tenant',
    ];

    private const TITLES = [
        'home' => 'Beranda', 'login' => 'Login', 'register-owner' => 'Registrasi Pemilik Kos',
        'register-tenant' => 'Registrasi Penghuni', 'admin-dashboard' => 'Dashboard Admin',
        'admin-users' => 'Kelola Pengguna', 'admin-kos' => 'Data Kos Terdaftar',
        'owner-dashboard' => 'Dashboard Pemilik Kos', 'owner-kos' => 'Kelola Kos',
        'owner-rooms' => 'Kelola Kamar', 'owner-residents' => 'Kelola Penghuni',
        'owner-complaints' => 'Keluhan Penghuni', 'tenant-dashboard' => 'Dashboard Penghuni',
        'tenant-kos' => 'Informasi Kos dan Kamar', 'tenant-complaints' => 'Keluhan Saya',
    ];

    public static function resolve(): string
    {
        $default = Auth::check() ? Auth::dashboardPage() : 'home';
        $page = Request::query('page', $default);
        $valid = array_merge(self::PUBLIC_PAGES, array_keys(self::ROLE_PAGES));
        if (!in_array($page, $valid, true)) {
            $page = $default;
        }

        if (isset(self::ROLE_PAGES[$page])) {
            if (!Auth::check()) {
                Flash::set('error', 'Silakan login untuk membuka halaman tersebut.');
                Response::redirect('login');
            }
            if (Auth::role() !== self::ROLE_PAGES[$page]) {
                Flash::set('error', 'Halaman tersebut tidak tersedia untuk jenis akun ini.');
                Response::redirect(Auth::dashboardPage());
            }
        }

        // Pengguna yang sudah login tidak perlu membuka halaman publik; arahkan ke dashboard perannya.
        if (in_array($page, self::PUBLIC_PAGES, true) && Auth::check()) {
            Response::redirect(Auth::dashboardPage());
        }

        return $page;
    }

    public static function title(string $page): string
    {
        return self::TITLES[$page] ?? 'Sistem Informasi Kos';
    }

    public static function viewFile(string $page): string
    {
        return dirname(__DIR__, 2) . '/views/pages/' . $page . '.php';
    }
}
