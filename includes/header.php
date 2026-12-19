<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Dashboard') ?> | SIMASET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark app-navbar">
    <div class="container py-2">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
            <span class="brand-mark">S</span> SIMASET
        </a>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <a class="nav-link text-white" href="index.php">Dashboard</a>
            <a class="nav-link text-white" href="index.php#pengguna">Pengguna</a>
            <a class="nav-link text-white" href="index.php#produk">Produk</a>
        </div>
    </div>
</nav>
<main class="container py-4 py-md-5">
