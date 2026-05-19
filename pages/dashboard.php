<?php
// DATA RINGKASAN
$totalProduk = 0;
$totalStok   = 0;

// Total Produk
$resultProduk = $koneksi->query(
    "SELECT COUNT(*) AS total FROM produk"
);
if ($resultProduk) {
    $totalProduk = $resultProduk->fetch_assoc()['total'] ?? 0;
}

// Total Stok
$resultStok = $koneksi->query(
    "SELECT SUM(stok) AS total FROM produk"
);
if ($resultStok) {
    $totalStok = $resultStok->fetch_assoc()['total'] ?? 0;
}
?>

<?php
// TOTAL PRODUK
$totalProduk = $koneksi
    ->query("SELECT COUNT(*) AS total FROM produk")
    ->fetch_assoc()['total'] ?? 0;

// TOTAL STOK
$totalStok = $koneksi
    ->query("SELECT SUM(stok) AS total FROM produk")
    ->fetch_assoc()['total'] ?? 0;

// TOTAL BARANG MASUK
$totalMasuk = $koneksi
    ->query("SELECT SUM(jumlah) AS total FROM barang_masuk")
    ->fetch_assoc()['total'] ?? 0;

// TOTAL BARANG KELUAR
$totalKeluar = $koneksi
    ->query("SELECT SUM(jumlah) AS total FROM barang_keluar")
    ->fetch_assoc()['total'] ?? 0;
?>


<?php require 'partials/header.php'; ?>
<?php require 'partials/sidebar.php'; ?>

<div class="col-md-10 p-4 fade-in-section">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1 text-white">Dashboard Ringkasan</h4>
            <small class="text-muted">Pantau status stok dan pergerakan barang Anda secara real-time</small>
        </div>
    </div>

    <div class="row g-4">

        <!-- CARD TOTAL PRODUK -->
        <div class="col-md-3">
            <div class="card stat-card-glow-primary h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted d-block mb-1 text-uppercase fs-7 fw-bold">Jenis Produk</span>
                        <h3 class="mb-0 text-white fw-bold"><?= number_format($totalProduk) ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary">
                        <i class="fa fa-box fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD TOTAL STOK -->
        <div class="col-md-3">
            <div class="card stat-card-glow-success h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted d-block mb-1 text-uppercase fs-7 fw-bold">Total Stok</span>
                        <h3 class="mb-0 text-success fw-bold"><?= number_format($totalStok) ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-3 text-success">
                        <i class="fa fa-cubes fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD TOTAL BARANG MASUK -->
        <div class="col-md-3">
            <div class="card stat-card-glow-info h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted d-block mb-1 text-uppercase fs-7 fw-bold">Barang Masuk</span>
                        <h3 class="mb-0 text-info fw-bold"><?= number_format($totalMasuk) ?></h3>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded-3 text-info">
                        <i class="fa fa-arrow-circle-down fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD TOTAL BARANG KELUAR -->
        <div class="col-md-3">
            <div class="card stat-card-glow-danger h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted d-block mb-1 text-uppercase fs-7 fw-bold">Barang Keluar</span>
                        <h3 class="mb-0 text-danger fw-bold"><?= number_format($totalKeluar) ?></h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded-3 text-danger">
                        <i class="fa fa-arrow-circle-up fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row mt-4 g-4">

        <div class="col-md-8">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-bold text-white d-flex align-items-center">
                    <i class="fa-solid fa-chart-bar me-2 text-info"></i> Grafik Barang Masuk & Keluar
                </div>
                <div class="card-body d-flex align-items-center justify-content-center p-4">
                    <canvas id="stokChart" style="max-height: 250px;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-bold text-white">
                    <i class="fa-solid fa-bolt me-2 text-warning"></i> Quick Actions
                </div>
                <div class="card-body d-flex flex-column gap-3 justify-content-center">
                    <a href="index.php?page=produk" class="btn btn-outline-primary w-100 text-start py-3">
                        <i class="fa fa-tags me-2"></i> Kelola Data Produk
                    </a>
                    <a href="index.php?page=barang_masuk_create" class="btn btn-success w-100 text-start py-3">
                        <i class="fa fa-plus-circle me-2"></i> Input Barang Masuk
                    </a>
                    <a href="index.php?page=barang_keluar_create" class="btn btn-danger w-100 text-start py-3">
                        <i class="fa fa-minus-circle me-2"></i> Input Barang Keluar
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require 'partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('stokChart').getContext('2d');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Barang Masuk', 'Barang Keluar'],
        datasets: [{
            label: 'Total Transaksi',
            data: [
                <?= (int)$totalMasuk ?>,
                <?= (int)$totalKeluar ?>
            ],
            backgroundColor: [
                'rgba(16, 185, 129, 0.45)',  // Emerald Green
                'rgba(239, 68, 68, 0.45)'    // Rose Red
            ],
            borderColor: [
                '#10b981',
                '#ef4444'
            ],
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(17, 24, 39, 0.95)',
                titleFont: { family: 'Outfit' },
                bodyFont: { family: 'Outfit' },
                borderColor: 'rgba(255,255,255,0.08)',
                borderWidth: 1
            }
        },
        scales: {
            x: {
                grid: {
                    color: 'rgba(255, 255, 255, 0.04)',
                    drawBorder: false
                },
                ticks: {
                    color: '#9ca3af',
                    font: { family: 'Outfit', size: 12 }
                }
            },
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(255, 255, 255, 0.04)',
                    drawBorder: false
                },
                ticks: {
                    color: '#9ca3af',
                    font: { family: 'Outfit', size: 12 },
                    stepSize: 5
                }
            }
        }
    }
});
</script>

