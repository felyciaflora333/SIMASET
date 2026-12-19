<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';
$pageTitle = 'Dashboard';
$users = $products = [];
if ($db) {
    try {
        $users = (new Pengguna($db))->all();
        $products = (new Produk($db))->all();
    } catch (PDOException $error) {
        error_log($error->getMessage());
        $dbError = 'Data tidak dapat dimuat. Periksa tabel pengguna dan produk.';
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="mb-4">
    <h1 class="page-heading h2 mb-2">Dashboard</h1>
    <p class="text-secondary mb-0">Kelola data pengguna dan produk dalam satu tempat.</p>
</div>
<?php if ($dbError): ?>
    <div class="alert alert-danger" role="alert"><?= e($dbError) ?></div>
<?php endif; ?>
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-lg-4"><div class="card metric h-100 p-3 p-lg-4">
        <span class="text-secondary">Total pengguna</span>
        <strong class="metric-value"><?= $dbError ? '—' : count($users) ?></strong>
    </div></div>
    <div class="col-12 col-sm-6 col-lg-4"><div class="card metric h-100 p-3 p-lg-4">
        <span class="text-secondary">Total produk</span>
        <strong class="metric-value"><?= $dbError ? '—' : count($products) ?></strong>
    </div></div>
    <div class="col-12 col-sm-6 col-lg-4"><div class="card metric h-100 p-3 p-lg-4">
        <span class="text-secondary">Total stok</span>
        <strong class="metric-value"><?= $dbError ? '—' : number_format(array_sum(array_column($products, 'stok')), 0, ',', '.') ?></strong>
    </div></div>
</div>
<?php foreach (['pengguna' => $users, 'produk' => $products] as $entity => $rows):
    $isUser = $entity === 'pengguna';
    $label = ucfirst($entity);
    $idKey = 'id_' . $entity;
?>
<section id="<?= e($entity) ?>" class="card mb-4">
    <div class="p-3 p-md-4 d-flex align-items-center justify-content-between gap-3 flex-wrap">
        <div><h2 class="section-title mb-1">Data <?= e($label) ?></h2>
        <span class="small text-secondary"><?= count($rows) ?> data terdaftar</span></div>
        <a class="btn btn-primary <?= $dbError ? 'disabled' : '' ?>" href="tambah_<?= e($entity) ?>.php">+ Tambah <?= e($label) ?></a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th scope="col">ID</th><th scope="col"><?= $isUser ? 'Nama' : 'Nama Produk' ?></th>
            <?php if ($isUser): ?><th scope="col">Email</th><?php else: ?><th scope="col">Harga</th><th scope="col">Stok</th><?php endif; ?>
            <th scope="col" class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="<?= $isUser ? 4 : 5 ?>" class="empty-state text-center"><?= $dbError ? 'Data tidak dapat dimuat.' : 'Tidak ada data ' . e($entity) . '.' ?></td></tr>
            <?php else: foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row[$idKey]) ?></td>
                    <td class="table-name"><?= e($row[$isUser ? 'nama' : 'nama_produk']) ?></td>
                    <?php if ($isUser): ?><td class="table-email"><?= e($row['email']) ?></td>
                    <?php else: ?><td class="text-nowrap"><?= e(rupiah((int)$row['harga'])) ?></td><td><?= e($row['stok']) ?></td><?php endif; ?>
                    <td class="text-end action-cell">
                        <a class="btn btn-sm btn-outline-primary" href="update_<?= e($entity) ?>.php?id=<?= e($row[$idKey]) ?>">Edit</a>
                        <form class="delete-form d-inline" method="post" action="delete.php">
                            <input type="hidden" name="table" value="<?= e($entity) ?>">
                            <input type="hidden" name="id" value="<?= e($row[$idKey]) ?>">
                            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endforeach; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
