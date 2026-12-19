<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Pengguna.php';
require_once __DIR__ . '/../models/Produk.php';
$db = null;
$dbError = null;
try {
    $db = Database::connect();
} catch (PDOException $error) {
    error_log('SIMASET database: ' . $error->getMessage());
    $dbError = 'Database belum terhubung. Pastikan MySQL aktif dan database.sql sudah diimpor.';
}
