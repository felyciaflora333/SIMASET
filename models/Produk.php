<?php
declare(strict_types=1);

require_once __DIR__ . '/Model.php';

/** Operasi CRUD untuk tabel produk. */
final class Produk extends Model
{
    public function all(): array
    {
        return $this->query('SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk DESC')->fetchAll();
    }
    public function find(int $id): ?array
    {
        return $this->query('SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ?', [$id])->fetch() ?: null;
    }
    public function create(array $data): void
    {
        $this->query('INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)', [$data['nama_produk'], $data['harga'], $data['stok']]);
    }
    public function update(int $id, array $data): void
    {
        $this->query('UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?', [$data['nama_produk'], $data['harga'], $data['stok'], $id]);
    }
    public function delete(int $id): bool
    {
        return $this->query('DELETE FROM produk WHERE id_produk = ?', [$id])->rowCount() > 0;
    }
}
