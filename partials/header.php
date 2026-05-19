<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Inventori</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Fonts Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- CSS Custom -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- Flash Session Messages for Toasts -->
<?php if (isset($_SESSION['flash_success'])): ?>
    <div id="flash-message" data-type="success" data-message="<?= htmlspecialchars($_SESSION['flash_success']) ?>" style="display:none;"></div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>
<?php if (isset($_SESSION['flash_error'])): ?>
    <div id="flash-message" data-type="error" data-message="<?= htmlspecialchars($_SESSION['flash_error']) ?>" style="display:none;"></div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand-gradient">
            <i class="fa fa-box-open me-2"></i>STOK BARANG
        </span>

        <div class="d-flex align-items-center">
            <span class="navbar-user-tag me-3">
                <i class="fa fa-user me-2 text-info"></i>
                <?= htmlspecialchars($_SESSION['user']['username'] ?? 'User') ?>
            </span>

            <a href="index.php?page=logout"
               class="btn btn-outline-danger btn-sm"
               onclick="return confirm('Yakin ingin logout?')">
                <i class="fa-solid fa-sign-out-alt me-1"></i>Logout
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

