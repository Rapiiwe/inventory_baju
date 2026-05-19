<?php
$currentPage = $_GET['page'] ?? '';
?>

<div class="col-md-2 sidebar-container p-3">
    <ul class="nav flex-column pt-2">

        <li class="nav-item">
            <a class="sidebar-nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>"
               href="index.php?page=dashboard">
                <i class="fa fa-chart-pie me-3"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="sidebar-nav-link <?= ($currentPage === 'produk' || $currentPage === 'produk_create' || $currentPage === 'produk_edit') ? 'active' : '' ?>"
               href="index.php?page=produk">
                <i class="fa fa-tags me-3"></i>
                Data Produk
            </a>
        </li>

        <li class="nav-item">
            <a class="sidebar-nav-link <?= ($currentPage === 'barang_masuk' || $currentPage === 'barang_masuk_create') ? 'active' : '' ?>"
               href="index.php?page=barang_masuk">
                <i class="fa fa-arrow-circle-down me-3 text-success"></i>
                Barang Masuk
            </a>
        </li>

        <li class="nav-item">
            <a class="sidebar-nav-link <?= ($currentPage === 'barang_keluar' || $currentPage === 'barang_keluar_create') ? 'active' : '' ?>"
               href="index.php?page=barang_keluar">
                <i class="fa fa-arrow-circle-up me-3 text-danger"></i>
                Barang Keluar
            </a>
        </li>

    </ul>
</div>

