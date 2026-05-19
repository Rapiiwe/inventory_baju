<?php
// DATA PRODUK
$result = $koneksi->query("SELECT * FROM produk ORDER BY id DESC");
?>

<?php require 'partials/header.php'; ?>
<?php require 'partials/sidebar.php'; ?>

<div class="col-md-10 p-4 fade-in-section">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 text-white">Data Produk</h4>
            <small class="text-muted">Kelola data inventori produk pakaian Anda</small>
        </div>
        
        <a href="index.php?page=produk_create" class="btn btn-success">
            <i class="fa fa-plus-circle"></i> Tambah Produk
        </a>
    </div>

    <!-- SEARCH & INFO BAR -->
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0" style="border-color: var(--card-border);">
                    <i class="fa fa-search text-muted"></i>
                </span>
                <input type="text" 
                       id="tableSearch" 
                       class="form-control border-start-0" 
                       placeholder="Cari produk..." 
                       style="border-color: var(--card-border);">
            </div>
        </div>
    </div>
    
    <div class="card shadow-sm">
        <div class="card-body p-0 table-responsive">
    
            <?php if ($result && $result->num_rows > 0): ?>
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="80">ID</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th width="150" class="text-end">Harga</th>
                            <th width="100" class="text-center">Stok</th>
                            <th width="180" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
    
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="text-muted">#<?= $row['id'] ?></td>
                            <td class="fw-bold text-white"><?= htmlspecialchars($row['nama']) ?></td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-20 text-secondary border border-secondary border-opacity-30">
                                    <?= htmlspecialchars($row['kategori']) ?>
                                </span>
                            </td>
                            <td class="text-end fw-medium text-info">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <?php if ($row['stok'] <= 5): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-20 px-2.5 py-1">
                                        <?= $row['stok'] ?> (Kritis)
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-2.5 py-1">
                                        <?= $row['stok'] ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="index.php?page=produk_edit&id=<?= $row['id'] ?>"
                                   class="btn btn-outline-primary btn-sm me-1">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
    
                                <a href="index.php?page=produk_delete&id=<?= $row['id'] ?>"
                                   class="btn btn-outline-danger btn-sm"
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                    <i class="fa fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
    
                    </tbody>
                </table>
            <?php else: ?>
                <div class="p-5 text-center text-muted">
                    <i class="fa-solid fa-box-open fa-3x mb-3 text-secondary opacity-30"></i>
                    <p class="mb-0">Belum ada data produk terdaftar.</p>
                </div>
            <?php endif; ?>
    
        </div>
    </div>
</div>

<?php require 'partials/footer.php'; ?>

