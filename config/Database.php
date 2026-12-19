<?php
declare(strict_types=1);

/** Menyediakan satu koneksi PDO ke database MySQL/MariaDB. */
final class Database
{
    public static function connect(): PDO
    {
        return new PDO(
            'mysql:host=localhost;port=3306;dbname=simaset_db;charset=utf8mb4',
            'root', // Pengguna bawaan XAMPP lokal.
            '',     // Sesuaikan jika MySQL lokal memiliki kata sandi.
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }
}
