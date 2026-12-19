<?php
declare(strict_types=1);

/** Mengamankan teks pada saat ditampilkan pada HTML. */
function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Membersihkan spasi dan menolak tipe input selain string. */
function input(array $data, string $key): string {
    return isset($data[$key]) && is_string($data[$key]) ? trim($data[$key]) : '';
}

/** Memastikan teks sesuai batas VARCHAR(100) dan tanpa karakter kontrol. */
function validName(string $name): bool {
    $length = preg_match_all('/./us', $name);
    return $length !== false && $length >= 1 && $length <= 100
        && !preg_match('/[\x00-\x1F\x7F<>]/u', $name);
}

/** Harga/stok harus bilangan bulat nonnegatif yang muat dalam INT MySQL. */
function validNumber(string $number): ?int {
    if (!preg_match('/^[0-9]+$/D', $number)) return null;
    $digits = ltrim($number, '0');
    if ($digits === '') return 0;
    if (strlen($digits) > 10 || (float)$digits > 2147483647) return null;
    return (int)$digits;
}

/** ID harus bilangan bulat positif. */
function validId(mixed $raw): ?int {
    if (!is_string($raw)) return null;
    $id = validNumber($raw);
    return ($id !== null && $id > 0) ? $id : null;
}

/** Validasi semua field di server. Teks SQL diperlakukan sebagai data literal. */
function validateData(string $entity, array $source): array {
    if ($entity === 'pengguna') {
        $data = ['nama' => input($source, 'nama'), 'email' => input($source, 'email')];
        if (!validName($data['nama'])) throw new InvalidArgumentException('Nama wajib diisi, maksimal 100 karakter, tanpa tag HTML.');
        if (strlen($data['email']) > 100 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Format email tidak valid. Contoh: nama@ipwija.ac.id.');
        }
    } else {
        $data = ['nama_produk' => input($source, 'nama_produk'),
                 'harga' => input($source, 'harga'), 'stok' => input($source, 'stok')];
        if (!validName($data['nama_produk'])) throw new InvalidArgumentException('Nama produk wajib diisi, maksimal 100 karakter, tanpa tag HTML.');
        foreach (['harga', 'stok'] as $field) {
            $number = validNumber($data[$field]);
            if ($number === null) throw new InvalidArgumentException(ucfirst($field) . ' harus berupa bilangan bulat 0–2.147.483.647.');
            $data[$field] = $number;
        }
    }
    return $data;
}

/** Token mencegah permintaan perubahan data yang berasal dari situs lain. */
function csrfToken(): string {
    if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function checkCsrf(): void {
    $token = input($_POST, 'csrf');
    if ($token === '' || !hash_equals(csrfToken(), $token)) {
        throw new InvalidArgumentException('Permintaan tidak valid. Muat ulang halaman dan coba kembali.');
    }
}

/** Flash message disimpan di session, kemudian ditampilkan lewat SweetAlert2. */
function flash(string $icon, string $message): void {
    $_SESSION['flash'] = ['icon' => $icon, 'text' => $message];
}
function redirect(string $url = 'index.php'): never {
    header('Location: ' . $url);
    exit;
}
function rupiah(int $amount): string {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}
