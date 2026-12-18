<?php
declare(strict_types=1);

namespace KosHub\Services;

use KosHub\Core\AppException;

/**
 * Validasi dan penyimpanan foto kos (JPG/PNG/WEBP, maksimal 2 MB).
 * Jenis file diperiksa dari isi gambar, bukan dari nama file.
 */
final class FotoKosUploader
{
    private const MAX_SIZE = 2 * 1024 * 1024;
    private const EXTENSIONS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    private const PUBLIC_DIR = 'assets/uploads/kos';

    /** Mengembalikan path foto yang tersimpan, atau null jika tidak ada file yang dipilih. */
    public function upload(?array $file): ?string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new AppException('Foto kos gagal diunggah. Coba pilih file lain.');
        }
        if ((int)($file['size'] ?? 0) > self::MAX_SIZE) {
            throw new AppException('Ukuran foto maksimal 2 MB.');
        }
        $tmp = (string)($file['tmp_name'] ?? '');
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            throw new AppException('File foto tidak valid.');
        }

        $info = @getimagesize($tmp);
        $mime = is_array($info) ? (string)($info['mime'] ?? '') : '';
        if (!isset(self::EXTENSIONS[$mime])) {
            throw new AppException('Foto harus berformat JPG, PNG, atau WEBP.');
        }

        $directory = dirname(__DIR__, 2) . '/' . self::PUBLIC_DIR;
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new AppException('Folder penyimpanan foto tidak dapat dibuat.');
        }

        $filename = 'kos-' . bin2hex(random_bytes(10)) . '.' . self::EXTENSIONS[$mime];
        if (!move_uploaded_file($tmp, $directory . '/' . $filename)) {
            throw new AppException('Foto tidak dapat disimpan ke folder website.');
        }
        return self::PUBLIC_DIR . '/' . $filename;
    }
}
