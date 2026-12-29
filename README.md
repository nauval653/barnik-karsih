<?php
require_once 'header.php';

// Filter Parameter untuk Grafik
$filter_mode = $_GET['mode'] ?? 'harian'; // harian, bulanan, tahunan
$selected_bulan = $_GET['bulan'] ?? date('m');
$selected_tahun = $_GET['tahun'] ?? date('Y');

// Ringkasan Dashboard
$res_stok = mysqli_query($conn, "SELECT SUM(stok) as total_stok, COUNT(id) as total_jenis FROM barang");
$data_stok = mysqli_fetch_assoc($res_stok);

$res_terjual = mysqli_query($conn, "SELECT SUM(qty) as total_terjual, SUM(subtotal) as total_omset, SUM(profit) as total_profit FROM detail_transaksi");
$data_penjualan = mysqli_fetch_assoc($res_terjual);

$total_stok = $data_stok['total_stok'] ?? 0;
$total_jenis = $data_stok['total_jenis'] ?? 0;
$total_terjual = $data_penjualan['total_terjual'] ?? 0;
$total_pendapatan = $data_penjualan['total_omset'] ?? 0;
$total_profit = $data_penjualan['total_profit'] ?? 0;

// Data Chart Berdasarkan Filter
$dates = [];
$profits = [];
$revenues = [];

if ($filter_mode == 'harian') {
    // Grafik per hari dalam bulan & tahun yang dipilih (atau 7 hari terakhir jika kosong, mari buat per hari dalam bulan terpilih)
    $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $selected_bulan, $selected_tahun);
    for ($d = 1; $d <= $jumlah_hari; $d++) {
        $tanggal_str = sprintf("%04d-%02d-%02d", $selected_tahun, $selected_bulan, $d);
        $dates[] = "$d " . date('M', mktime(0, 0, 0, $selected_bulan, 1));
        
        $q = mysqli_query($conn, "SELECT SUM(t.total_akhir) as omset, SUM(dt.profit) as profit 
                                  FROM transaksi t 
                                  LEFT JOIN detail_transaksi dt ON t.no_nota = dt.no_nota 
                                  WHERE DATE(t.tanggal) = '$tanggal_str'");
        $r = mysqli_fetch_assoc($q);
        $revenues[] = $r['omset'] ?? 0;
        $profits[] = $r['profit'] ?? 0;
    }
} elseif ($filter_mode == 'bulanan') {
    // Grafik per bulan dalam tahun terpilih
    $nama_bulan = [1=>'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    foreach ($nama_bulan as $m_num => $m_name) {
        $dates[] = $m_name . " " . $selected_tahun;
        
        $q = mysqli_query($conn, "SELECT SUM(t.total_akhir) as omset, SUM(dt.profit) as profit 
                                  FROM transaksi t 
                                  LEFT JOIN detail_transaksi dt ON t.no_nota = dt.no_nota 
                                  WHERE MONTH(t.tanggal) = '$m_num' AND YEAR(t.tanggal) = '$selected_tahun'");
        $r = mysqli_fetch_assoc($q);
        $revenues[] = $r['omset'] ?? 0;
        $profits[] = $r['profit'] ?? 0;
    }
} elseif ($filter_mode == 'tahunan') {
    // Grafik 5 tahun terakhir
    $curr_y = (int)$selected_tahun;
    for ($y = $curr_y - 4; $y <= $curr_y; $y++) {
        $dates[] = (string)$y;
        
        $q = mysqli_query($conn, "SELECT SUM(t.total_akhir) as omset, SUM(dt.profit) as profit 
                                  FROM transaksi t 
                                  LEFT JOIN detail_transaksi dt ON t.no_nota = dt.no_nota 
                                  WHERE YEAR(t.tanggal) = '$y'");
        $r = mysqli_fetch_assoc($q);
        $revenues[] = $r['omset'] ?? 0;
        $profits[] = $r['profit'] ?? 0;
    }
}
?>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-xl">
        <div class="card card-custom p-3 border-start border-4 border-primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-bold small">TOTAL STOK BARANG</div>
                    <h3 class="fw-extrabold mb-0 text-primary"><?= number_format($total_stok) ?> <small class="fs-6 text-muted">Pcs</small></h3>
                </div>
                <div class="stat-card-icon bg-primary-subtle text-primary">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 col-xl">
        <div class="card card-custom p-3 border-start border-4 border-info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-bold small">JUMLAH ITEM BARANG</div>
                    <h3 class="fw-extrabold mb-0 text-info"><?= number_format($total_jenis) ?> <small class="fs-6 text-muted">Jenis</small></h3>
                </div>
                <div class="stat-card-icon bg-info-subtle text-info">
                    <i class="fa-solid fa-tags"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-xl">
        <div class="card card-custom p-3 border-start border-4 border-warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-bold small">BARANG TERJUAL</div>
                    <h3 class="fw-extrabold mb-0 text-warning"><?= number_format($total_terjual) ?> <small class="fs-6 text-muted">Items</small></h3>
                </div>
                <div class="stat-card-icon bg-warning-subtle text-warning">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl">
        <div class="card card-custom p-3 border-start border-4 border-success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-bold small">TOTAL PENDAPATAN</div>
                    <h3 class="fw-extrabold mb-0 text-success"><?= rupiah($total_pendapatan) ?></h3>
                </div>
                <div class="stat-card-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl">
        <div class="card card-custom p-3 border-start border-4 border-danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-bold small">PROFIT PENJUALAN</div>
                    <h3 class="fw-extrabold mb-0 text-danger"><?= rupiah($total_profit) ?></h3>
                </div>
                <div class="stat-card-icon bg-danger-subtle text-danger">
                    <i class="fa-solid fa-chart-line-up"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart Pendapatan & Profit dengan Filter -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="fw-bold mb-0"><i class="fa-solid fa-chart-area text-primary me-2"></i> Grafik Pendapatan & Profit Interaktif</h5>
        
        <!-- Form Filter Grafik per Hari / Bulan / Tahun -->
        <form method="GET" class="d-flex gap-2 align-items-center flex-wrap">
            <select name="mode" class="form-select form-select-sm fw-bold w-auto" onchange="this.form.submit()">
                <option value="harian" <?= $filter_mode == 'harian' ? 'selected' : '' ?>>Filter Harian (Per Bulan)</option>
                <option value="bulanan" <?= $filter_mode == 'bulanan' ? 'selected' : '' ?>>Filter Bulanan (Per Tahun)</option>
                <option value="tahunan" <?= $filter_mode == 'tahunan' ? 'selected' : '' ?>>Filter Tahunan</option>
            </select>

            <?php if($filter_mode != 'tahunan'): ?>
            <select name="bulan" class="form-select form-select-sm fw-bold w-auto">
                <?php 
                $months = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                foreach($months as $num => $name):
                ?>
                    <option value="<?= $num ?>" <?= $selected_bulan == $num ? 'selected' : '' ?>><?= $name ?></option>
                <?php endforeach; ?>
            </select>
            <?php endif; ?>

            <select name="tahun" class="form-select form-select-sm fw-bold w-auto">
                <?php for($y=date('Y'); $y>=2024; $y--): ?>
                    <option value="<?= $y ?>" <?= $selected_tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>

            <button type="submit" class="btn btn-sm btn-primary fw-bold"><i class="fa-solid fa-filter me-1"></i> Terapkan</button>
        </form>
    </div>

    <div style="height: 350px;">
        <canvas id="revenueChart"></canvas>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($dates) ?>,
            datasets: [
                {
                    label: 'Pendapatan (Rp)',
                    data: <?= json_encode($revenues) ?>,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true,
                    tension: 0.3,
                    borderWidth: 3
                },
                {
                    label: 'Profit Bersih (Rp)',
                    data: <?= json_encode($profits) ?>,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.3,
                    borderWidth: 3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { labels: { font: { weight: 'bold' } } }
            },
            scales: {
                y: { ticks: { font: { weight: 'bold' } } },
                x: { ticks: { font: { weight: 'bold' } } }
            }
        }
    });
});
</script>

<?php require_once 'footer.php'; ?>
