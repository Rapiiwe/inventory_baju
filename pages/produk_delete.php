<?php
// Ambil ID dari URL
$id = $_GET['id'] ?? null;

if (!$id) {
    $_SESSION['flash_error'] = "ID produk tidak valid.";
    header("Location: index.php?page=produk");
    exit;
}

// Cek apakah produk terhubung ke transaksi masuk
$checkMasuk = $koneksi->prepare("SELECT COUNT(*) AS total FROM barang_masuk WHERE produk_id = ?");
$checkMasuk->bind_param("i", $id);
$checkMasuk->execute();
$totalMasuk = $checkMasuk->get_result()->fetch_assoc()['total'] ?? 0;

// Cek apakah produk terhubung ke transaksi keluar
$checkKeluar = $koneksi->prepare("SELECT COUNT(*) AS total FROM barang_keluar WHERE produk_id = ?");
$checkKeluar->bind_param("i", $id);
$checkKeluar->execute();
$totalKeluar = $checkKeluar->get_result()->fetch_assoc()['total'] ?? 0;

if ($totalMasuk > 0 || $totalKeluar > 0) {
    $_SESSION['flash_error'] = "Gagal menghapus! Produk ini sudah memiliki riwayat transaksi masuk/keluar.";
} else {
    // Jalankan hapus jika aman
    $stmt = $koneksi->prepare("DELETE FROM produk WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['flash_success'] = "Produk berhasil dihapus.";
    } else {
        $_SESSION['flash_error'] = "Gagal menghapus produk dari database.";
    }
}

// Redirect kembali ke data produk
header("Location: index.php?page=produk");
exit;

