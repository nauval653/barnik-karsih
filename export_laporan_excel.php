<?php
require_once 'config.php';
check_login();

$filter_hari = $_GET['hari'] ?? '';
$filter_bulan = $_GET['bulan'] ?? '';
$filter_tahun = $_GET['tahun'] ?? '';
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

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Penjualan_Barnik_Karsih_" . date('Y-m-d') . ".xls");

$res = mysqli_query($conn, "SELECT dt.*, t.tanggal, t.kasir FROM detail_transaksi dt JOIN transaksi t ON dt.no_nota = t.no_nota WHERE $where_sql ORDER BY t.tanggal DESC");
?>
<table border="1">
    <thead>
        <tr style="background-color: #10b981; color: white;">
            <th>No</th>
            <th>Tanggal</th>
            <th>No Nota</th>
            <th>Kasir</th>
            <th>Nama Barang</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Qty</th>
            <th>Total Subtotal</th>
            <th>Profit</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while($r = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $r['tanggal'] ?></td>
            <td><?= $r['no_nota'] ?></td>
            <td><?= $r['kasir'] ?></td>
            <td><?= $r['nama_barang'] ?></td>
            <td><?= $r['harga_beli'] ?></td>
            <td><?= $r['harga_jual'] ?></td>
            <td><?= $r['qty'] ?></td>
            <td><?= $r['subtotal'] ?></td>
            <td><?= $r['profit'] ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
