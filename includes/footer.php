</main>
<footer class="container text-secondary small py-4 border-top">
    SIMASET · Sistem Manajemen Multi-Tabel Sederhana
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script src="assets/app.js"></script>
<?php
$notification = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
if (isset($dbError) && $dbError !== null) $notification = ['icon' => 'error', 'text' => $dbError];
if ($notification): ?>
<script>
    showMessage(<?= json_encode($notification, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?>);
</script>
<?php endif; ?>
</body>
</html>
