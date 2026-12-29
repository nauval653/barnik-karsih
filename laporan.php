<?php
require_once 'header.php';

// Hapus Transaksi
if (isset($_GET['delete_tx'])) {
    $nota_del = mysqli_real_escape_string($conn, $_GET['delete_tx']);
    mysqli_query($conn, "DELETE FROM transaksi WHERE no_nota = '$nota_del'");
    echo "<script>window.location='laporan.php';</script>";
}

// Filter Options
$filter_hari = $_GET['hari'] ?? '';
$filter_bulan = $_GET['bulan'] ?? date('m');
$filter_tahun = $_GET['tahun'] ?? date('Y');
$search_q = $_GET['search_q'] ?? '';

$where_laporan = ["1=1"];
if (!empty($filter_hari)) $where_laporan[] = "DAY(t.tanggal) = '$filter_hari'";
if (!empty($filter_bulan)) $where_laporan[] = "MONTH(t.tanggal) = '$filter_bulan'";
if (!empty($filter_tahun)) $where_laporan[] = "YEAR(t.tanggal) = '$filter_tahun'";

if (!empty($search_q)) {
    $sq = mysqli_real_escape_string($conn, $search_q);
    $where_laporan[] = "(dt.nama_barang LIKE '%$sq%' OR dt.kode_barang LIKE '%$sq%' OR t.no_nota LIKE '%$sq%')";
}

$where_sql = implode(" AND ", $where_laporan);

$query_detail = "SELECT dt.*, t.tanggal, t.kasir, b.gambar_url, b.gambar_file
                 FROM detail_transaksi dt
                 JOIN transaksi t ON dt.no_nota = t.no_nota
                 LEFT JOIN barang b ON b.kode_barang = dt.kode_barang
                 WHERE $where_sql
                 ORDER BY t.tanggal DESC";

$res_laporan = mysqli_query($conn, $query_detail);

// Total Calculation
$total_kotor = 0;
$total_bersih = 0;
$rows = [];
while ($row = mysqli_fetch_assoc($res_laporan)) {
    $total_kotor += $row['subtotal'];
    $total_bersih += $row['profit'];
    $rows[] = $row;
}
?>

<div class="card card-custom p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="fw-bold mb-0"><i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i> Laporan Penjualan Mendetail</h5>
        <div>
            <a href="export_laporan_excel.php?bulan=<?= $filter_bulan ?>&tahun=<?= $filter_tahun ?>&hari=<?= $filter_hari ?>&search_q=<?= urlencode($search_q) ?>" class="btn btn-success fw-bold shadow-sm">
                <i class="fa-solid fa-file-excel me-1"></i> Download To Excel
            </a>
            <button onclick="window.print()" class="btn btn-warning fw-bold text-dark shadow-sm">
                <i class="fa-solid fa-print me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Form Cari Laporan Per Bulan & Item -->
    <form method="GET" class="row g-2 mb-4 bg-body-tertiary p-3 rounded-3 border">
        <div class="col-md-2">
            <label class="form-label small fw-bold">Pilih Hari</label>
            <select name="hari" class="form-select fw-bold">
                <option value="">-- Semua Hari --</option>
                <?php for($h=1; $h<=31; $h++): ?>
                    <option value="<?= $h ?>" <?= $filter_hari == $h ? 'selected' : '' ?>><?= $h ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Pilih Bulan</label>
            <select name="bulan" class="form-select fw-bold">
                <option value="">-- Semua Bulan --</option>
                <?php 
                $months = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                foreach($months as $num => $name):
                ?>
                    <option value="<?= $num ?>" <?= $filter_bulan == $num ? 'selected' : '' ?>><?= $name ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-bold">Pilih Tahun</label>
            <select name="tahun" class="form-select fw-bold">
                <?php for($y=date('Y'); $y>=2024; $y--): ?>
                    <option value="<?= $y ?>" <?= $filter_tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Cari Nama / ID Barang / Nota</label>
            <input type="text" name="search_q" class="form-control fw-bold" placeholder="Ketik kata kunci..." value="<?= htmlspecialchars($search_q) ?>">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary fw-bold w-100"><i class="fa-solid fa-magnifying-glass me-1"></i> Cari Laporan</button>
        </div>
    </form>

    <!-- Ringkasan Total Pendapatan -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="p-3 border rounded-3 bg-primary-subtle text-primary">
                <div class="small fw-bold">TOTAL PENDAPATAN KOTOR (JUMLAH HARGA JUAL):</div>
                <h3 class="fw-extrabold mb-0"><?= rupiah($total_kotor) ?></h3>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-3 border rounded-3 bg-success-subtle text-success">
                <div class="small fw-bold">TOTAL PENDAPATAN BERSIH (PROFIT):</div>
                <h3 class="fw-extrabold mb-0"><?= rupiah($total_bersih) ?></h3>
            </div>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle table-custom border">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>No Nota</th>
                    <th>Kasir</th>
                    <th>Foto</th>
                    <th>Nama Barang</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th class="text-center">Qty</th>
                    <th>Total Subtotal</th>
                    <th>Profit</th>
                    <th class="text-center">Aksi Struk</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($rows) > 0): ?>
                    <?php $no = 1; foreach($rows as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $r['tanggal'] ?></td>
                        <td><span class="badge bg-secondary"><?= $r['no_nota'] ?></span></td>
                        <td><?= htmlspecialchars($r['kasir'] ?? '') ?></td>
                        <td class="text-center">
                            <?php $foto_laporan = !empty($r['gambar_file']) ? $r['gambar_file'] : ($r['gambar_url'] ?? ''); ?>
                            <?php if ($foto_laporan): ?>
                                <img src="<?= htmlspecialchars($foto_laporan, ENT_QUOTES) ?>" alt="Foto <?= htmlspecialchars($r['nama_barang'], ENT_QUOTES) ?>" loading="lazy" style="width:54px;height:54px;object-fit:cover;border-radius:8px;border:1px solid #dee2e6" onerror="this.style.display='none'">
                            <?php else: ?><span class="text-muted small">Tanpa foto</span><?php endif; ?>
                        </td>
                        <td class="fw-bold"><?= htmlspecialchars($r['nama_barang']) ?></td>
                        <td><?= rupiah($r['harga_beli']) ?></td>
                        <td><?= rupiah($r['harga_jual']) ?></td>
                        <td class="text-center fw-bold"><?= $r['qty'] ?></td>
                        <td class="fw-bold"><?= rupiah($r['subtotal']) ?></td>
                        <td class="text-success fw-bold"><?= rupiah($r['profit']) ?></td>
                        <td class="text-center">
                            <a href="cetak_struk.php?nota=<?= $r['no_nota'] ?>" target="_blank" class="btn btn-sm btn-info text-white fw-bold me-1" title="Lihat Struk Detail & Print">
                                <i class="fa-solid fa-receipt"></i> Struk
                            </a>
                            <a href="laporan.php?delete_tx=<?= $r['no_nota'] ?>" class="btn btn-sm btn-danger fw-bold" onclick="return confirm('Yakin hapus seluruh transaksi nota ini?')" title="Hapus Transaksi">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="12" class="text-center text-muted py-4">Data laporan penjualan tidak ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>
