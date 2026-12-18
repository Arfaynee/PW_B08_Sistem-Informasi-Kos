<?php
declare(strict_types=1);

namespace KosHub\Core;

use KosHub\Controllers\AdminController;
use KosHub\Controllers\AuthController;
use KosHub\Controllers\KamarController;
use KosHub\Controllers\KeluhanController;
use KosHub\Controllers\KosController;
use KosHub\Controllers\PenghuniController;
use PDO;
use PDOException;
use Throwable;

/**
 * Menerima setiap form POST, memeriksa token CSRF dan peran pengguna,
 * lalu meneruskan ke method controller yang sesuai dengan field "action".
 */
final class ActionDispatcher
{
    /** action => [controller, method, peran yang diizinkan (null = publik)] */
    private const ROUTES = [
        'login' => [AuthController::class, 'login', null],
        'logout' => [AuthController::class, 'logout', null],
        'register-owner' => [AuthController::class, 'registerOwner', null],
        'register-tenant' => [AuthController::class, 'registerTenant', null],

        'create-kos' => [KosController::class, 'store', 'owner'],
        'update-kos' => [KosController::class, 'update', 'owner'],
        'delete-kos' => [KosController::class, 'destroy', 'owner'],

        'create-room' => [KamarController::class, 'store', 'owner'],
        'update-room' => [KamarController::class, 'update', 'owner'],
        'update-room-status' => [KamarController::class, 'updateStatus', 'owner'],
        'delete-room' => [KamarController::class, 'destroy', 'owner'],

        'assign-resident' => [PenghuniController::class, 'assign', 'owner'],
        'update-resident' => [PenghuniController::class, 'update', 'owner'],
        'checkout-resident' => [PenghuniController::class, 'checkout', 'owner'],

        'submit-complaint' => [KeluhanController::class, 'store', 'tenant'],
        'update-complaint' => [KeluhanController::class, 'updateStatus', 'owner'],

        'admin-update-owner' => [AdminController::class, 'updateOwner', 'admin'],
        'admin-delete-owner' => [AdminController::class, 'deleteOwner', 'admin'],
        'admin-update-tenant' => [AdminController::class, 'updateTenant', 'admin'],
        'admin-delete-tenant' => [AdminController::class, 'deleteTenant', 'admin'],
    ];

    /** Halaman yang boleh dituju kembali ketika terjadi kesalahan. */
    private const RETURN_PAGES = [
        'login', 'register-owner', 'register-tenant', 'owner-kos', 'owner-rooms',
        'owner-residents', 'owner-complaints', 'tenant-complaints', 'admin-users',
    ];

    public function __construct(private PDO $db)
    {
    }

    public function handle(): never
    {
        Csrf::verify();
        $action = Request::post('action');

        try {
            if (!isset(self::ROUTES[$action])) {
                throw new AppException('Aksi tidak dikenali.');
            }
            [$controllerClass, $method, $role] = self::ROUTES[$action];
            if ($role !== null) {
                Auth::requireRole($role);
            }
            (new $controllerClass($this->db))->$method();
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            Flash::set('error', $this->messageFor($error));
            $returnPage = Request::post('return_page');
            Response::redirect(in_array($returnPage, self::RETURN_PAGES, true)
                ? $returnPage
                : (Auth::check() ? Auth::dashboardPage() : 'login'));
        }

        // Setiap method controller selalu redirect; baris ini hanya pengaman.
        Response::redirect(Auth::dashboardPage());
    }

    private function messageFor(Throwable $error): string
    {
        if ($error instanceof AppException) {
            return $error->getMessage();
        }
        if ($error instanceof PDOException && str_contains($error->getMessage(), '1062')) {
            return 'Username atau nomor kamar sudah digunakan. Periksa kembali data yang dimasukkan.';
        }
        if ($error instanceof PDOException) {
            return 'Terjadi kesalahan database. Periksa data dan relasi yang digunakan.';
        }
        return 'Terjadi kesalahan pada sistem. Silakan coba lagi.';
    }
}
