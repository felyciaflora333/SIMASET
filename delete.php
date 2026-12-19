<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
try {
    // Hapus hanya melalui POST, dengan ID dan nama tabel yang valid.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new InvalidArgumentException('Penghapusan harus melalui tombol Hapus.');
    checkCsrf();
    $entity = input($_POST, 'table');
    $id = validId($_POST['id'] ?? null);
    if (!in_array($entity, ['pengguna', 'produk'], true) || $id === null) {
        throw new InvalidArgumentException('Tabel atau ID tidak valid.');
    }
    if (!$db) throw new InvalidArgumentException($dbError ?? 'Database belum terhubung.');
    $model = $entity === 'pengguna' ? new Pengguna($db) : new Produk($db);
    if (!$model->delete($id)) throw new InvalidArgumentException('Data tidak ditemukan.');
    flash('success', 'Data ' . $entity . ' berhasil dihapus.');
} catch (InvalidArgumentException $error) {
    flash('error', $error->getMessage());
} catch (PDOException $error) {
    error_log($error->getMessage());
    flash('error', 'Data gagal dihapus. Silakan coba lagi.');
}
redirect();
