<?php
declare(strict_types=1);
// Jalankan melalui PHP CLI, bukan browser.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Jalankan pengujian melalui terminal.'); }
require_once __DIR__ . '/../includes/functions.php';

$tests = [
    'Nama valid' => fn() => validName('Wawan'),
    'Nama kosong' => fn() => !validName(''),
    'Tanda HTML ditolak' => fn() => !validName('<script>'),
    'Email valid' => fn() => validateData('pengguna', ['nama'=>'Wawan', 'email'=>'Wawan@ipwija.ac.id'])['email'] === 'Wawan@ipwija.ac.id',
    'Harga valid' => fn() => validNumber('10000000') === 10000000,
    'Stok nol valid' => fn() => validNumber('0') === 0,
    'Stok negatif ditolak' => fn() => validNumber('-1') === null,
    'Harga teks ditolak' => fn() => validNumber('Sepuluh Ribu') === null,
    'Bilangan di luar batas ditolak' => fn() => validNumber('2147483648') === null,
    'ID kosong ditolak' => fn() => validId('') === null,
    'ID nol ditolak' => fn() => validId('0') === null,
    'Payload SQL menjadi teks literal' => fn() => validateData('pengguna', ['nama'=>"' OR '1'='1 --", 'email'=>'test@example.com'])['nama'] === "' OR '1'='1 --",
    'HTML di-escape' => fn() => e('<b>') === '&lt;b&gt;',
    'Email salah ditolak' => function() {
        try { validateData('pengguna', ['nama'=>'Wawan','email'=>'Wawan@ipwija']); return false; }
        catch (InvalidArgumentException $e) { return true; }
    },
];
$failed = 0;
foreach ($tests as $name => $test) {
    try { $ok = (bool)$test(); } catch (Throwable $e) { $ok = false; }
    echo ($ok ? '[LULUS] ' : '[GAGAL] ') . $name . PHP_EOL;
    if (!$ok) $failed++;
}
echo (count($tests) - $failed) . '/' . count($tests) . ' lulus.' . PHP_EOL;
exit($failed ? 1 : 0);
