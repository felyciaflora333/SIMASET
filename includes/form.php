<?php
declare(strict_types=1);
require_once __DIR__ . '/init.php';
// Halaman tambah/update menggunakan komponen yang sama untuk mencegah duplikasi.
$isUser = $entity === 'pengguna';
$label = ucfirst($entity);
$pageTitle = ($editing ? 'Edit ' : 'Tambah ') . $label;
$values = $isUser ? ['nama' => '', 'email' => ''] : ['nama_produk' => '', 'harga' => '', 'stok' => ''];
$id = $editing ? validId($_GET['id'] ?? null) : null;
if (!$db) {
    flash('error', $dbError ?? 'Database belum terhubung.');
    redirect();
}
$model = $isUser ? new Pengguna($db) : new Produk($db);
if ($editing) {
    try {
        $existing = $id === null ? null : $model->find($id);
        if (!$existing) {
            flash('error', 'Data ' . $entity . ' tidak ditemukan.');
            redirect();
        }
        $values = array_intersect_key($existing, $values);
    } catch (PDOException $error) {
        error_log($error->getMessage());
        flash('error', 'Data tidak dapat dimuat.');
        redirect();
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mempertahankan isian jika terjadi validasi gagal.
    foreach ($values as $field => $unused) $values[$field] = input($_POST, $field);
    try {
        checkCsrf();
        $data = validateData($entity, $_POST);
        if ($editing) $model->update($id, $data);
        else $model->create($data);
        flash('success', 'Data ' . $entity . ' berhasil ' . ($editing ? 'diperbarui.' : 'ditambahkan.'));
        redirect();
    } catch (InvalidArgumentException $error) {
        flash('error', $error->getMessage());
    } catch (PDOException $error) {
        error_log($error->getMessage());
        $message = $isUser && ($error->errorInfo[1] ?? null) === 1062
            ? 'Email sudah terdaftar. Gunakan email lain.' : 'Data tidak berhasil disimpan. Silakan coba lagi.';
        flash('error', $message);
    }
}
require __DIR__ . '/header.php';
?>
<div class="form-card">
    <a href="index.php" class="text-decoration-none d-inline-block mb-3">← Kembali ke dashboard</a>
    <div class="card p-4 p-md-5">
        <h1 class="page-heading h3 mb-2"><?= e($pageTitle) ?></h1>
        <p class="text-secondary mb-4">Lengkapi seluruh kolom berikut.</p>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <?php if ($editing): ?><div class="mb-3"><label class="form-label">ID <?= e($label) ?></label><input class="form-control" value="<?= e($id) ?>" readonly></div><?php endif; ?>
            <?php if ($isUser): ?>
                <div class="mb-3"><label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama" required maxlength="100" value="<?= e($values['nama']) ?>" placeholder="Contoh: Wawan"></div>
                <div class="mb-3"><label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required maxlength="100" value="<?= e($values['email']) ?>" placeholder="nama@ipwija.ac.id"></div>
            <?php else: ?>
                <div class="mb-3"><label for="nama_produk" class="form-label">Nama produk</label>
                    <input type="text" class="form-control" id="nama_produk" name="nama_produk" required maxlength="100" value="<?= e($values['nama_produk']) ?>" placeholder="Contoh: Macbook Pro 1 TB"></div>
                <div class="row">
                    <div class="col-sm-6 mb-3"><label for="harga" class="form-label">Harga (Rp)</label>
                        <input type="number" class="form-control" id="harga" name="harga" required min="0" max="2147483647" step="1" value="<?= e($values['harga']) ?>"></div>
                    <div class="col-sm-6 mb-3"><label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control" id="stok" name="stok" required min="0" max="2147483647" step="1" value="<?= e($values['stok']) ?>"></div>
                </div>
            <?php endif; ?>
            <div class="d-flex justify-content-end gap-2 flex-wrap mt-4">
                <a class="btn btn-outline-secondary" href="index.php">Batal</a>
                <button type="submit" class="btn btn-primary"><?= $editing ? 'Simpan perubahan' : 'Simpan data' ?></button>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>
