<?php
declare(strict_types=1);

namespace KosHub\Core;

/**
 * Autentikasi dan otorisasi berbasis session.
 * Peran: admin (Admin/Pemilik Web), owner (Pemilik Kos), tenant (Penghuni).
 */
final class Auth
{
    public const ROLES = ['admin', 'owner', 'tenant'];

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function role(): ?string
    {
        return self::user()['role'] ?? null;
    }

    /** ID akun yang sedang login (id_admin / id_pemilik / id_penghuni sesuai peran). */
    public static function id(): int
    {
        return (int)(self::user()['id'] ?? 0);
    }

    public static function login(array $account, string $role): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$account['id'],
            'name' => $account['nama'],
            'username' => $account['username'],
            'role' => $role,
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function dashboardPage(): string
    {
        return match (self::role()) {
            'admin' => 'admin-dashboard',
            'owner' => 'owner-dashboard',
            'tenant' => 'tenant-dashboard',
            default => 'home',
        };
    }

    public static function roleLabel(?string $role = null): string
    {
        return match ($role ?? self::role()) {
            'admin' => 'Administrator',
            'owner' => 'Pemilik Kos',
            'tenant' => 'Penghuni',
            default => 'Tamu',
        };
    }

    public static function requireRole(string $role): void
    {
        if (!self::check()) {
            Flash::set('error', 'Silakan login terlebih dahulu.');
            Response::redirect('login');
        }
        if (self::role() !== $role) {
            Flash::set('error', 'Kamu tidak memiliki akses ke halaman tersebut.');
            Response::redirect(self::dashboardPage());
        }
    }
}
