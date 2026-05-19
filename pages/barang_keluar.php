<?php
// Ambil history barang keluar + nama produk
$query = "
    SELECT 
        bk.id,
        bk.tanggal,
        bk.jumlah,
        p.nama
    FROM barang_keluar bk
    JOIN produk p ON bk.produk_id = p.id
    ORDER BY bk.tanggal DESC
";

$result = $koneksi->query($query);
?>

<?php require 'partials/header.php'; ?>
<?php require 'partials/sidebar.php'; ?>

<!-- CONTENT AREA -->
<div class="col-md-10 p-4 fade-in-section">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 text-white">Barang Keluar</h4>
            <small class="text-muted">Riwayat pencatatan barang keluar dari stok</small>
        </div>

        <a href="index.php?page=barang_keluar_create" class="btn btn-danger">
            <i class="fa fa-minus-circle"></i> Tambah Barang Keluar
        </a>
    </div>

    <!-- SEARCH BAR -->
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0" style="border-color: var(--card-border);">
                    <i class="fa fa-search text-muted"></i>
                </span>
                <input type="text" 
                       id="tableSearch" 
                       class="form-control border-start-0" 
                       placeholder="Cari riwayat..." 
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
                            <th width="180">Tanggal Keluar</th>
                            <th width="150" class="text-center">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="text-muted">#<?= $row['id'] ?></td>
                            <td class="fw-bold text-white"><?= htmlspecialchars($row['nama']) ?></td>
                            <td>
                                <i class="fa fa-calendar me-2 text-info opacity-75"></i>
                                <?= date('d M Y', strtotime($row['tanggal'])) ?>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2.5 py-1">
                                    -<?= $row['jumlah'] ?> pcs
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                    </tbody>
                </table>
            <?php else: ?>
                <div class="p-5 text-center text-muted">
                    <i class="fa-solid fa-arrow-up-long fa-3x mb-3 text-secondary opacity-30"></i>
                    <p class="mb-0">Belum ada riwayat barang keluar.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>

</div>
<!-- END CONTENT -->

<?php require 'partials/footer.php'; ?>

