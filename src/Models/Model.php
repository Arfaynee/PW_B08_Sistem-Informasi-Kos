<?php
declare(strict_types=1);

namespace KosHub\Models;

use PDO;

/**
 * Class dasar untuk semua model. Setiap model mewakili satu tabel
 * dan hanya berisi query ke tabel tersebut (beserta relasinya).
 */
abstract class Model
{
    public function __construct(protected PDO $db)
    {
    }

    protected function fetchOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    protected function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected function fetchCount(string $sql, array $params = []): int
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    /** Menjalankan INSERT/UPDATE/DELETE dan mengembalikan jumlah baris terpengaruh. */
    protected function execute(string $sql, array $params = []): int
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
}
