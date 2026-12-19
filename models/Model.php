<?php
declare(strict_types=1);

/** Kelas dasar: semua akses data menggunakan prepared statements. */
abstract class Model
{
    public function __construct(protected PDO $db) {}

    protected function query(string $sql, array $parameters = []): PDOStatement
    {
        $start = hrtime(true);
        $stmt = $this->db->prepare($sql);
        $stmt->execute($parameters);
        $ms = (hrtime(true) - $start) / 1e6;
        // Digunakan saat pengujian kinerja, bukan hasil pengukuran yang dibuat-buat.
        error_log(sprintf('SIMASET %s query: %.3f ms', static::class, $ms));
        return $stmt;
    }
}
