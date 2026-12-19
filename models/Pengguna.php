<?php
declare(strict_types=1);

require_once __DIR__ . '/Model.php';

/** Operasi CRUD untuk tabel pengguna. */
final class Pengguna extends Model
{
    public function all(): array
    {
        return $this->query('SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna DESC')->fetchAll();
    }
    public function find(int $id): ?array
    {
        return $this->query('SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = ?', [$id])->fetch() ?: null;
    }
    public function create(array $data): void
    {
        $this->query('INSERT INTO pengguna (nama, email) VALUES (?, ?)', [$data['nama'], $data['email']]);
    }
    public function update(int $id, array $data): void
    {
        $this->query('UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?', [$data['nama'], $data['email'], $id]);
    }
    public function delete(int $id): bool
    {
        return $this->query('DELETE FROM pengguna WHERE id_pengguna = ?', [$id])->rowCount() > 0;
    }
}
