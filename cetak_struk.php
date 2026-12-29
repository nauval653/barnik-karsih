<?php
require_once 'config.php';
check_login();

$nota = $_GET['nota'] ?? '';
$q_tx = mysqli_query($conn, "SELECT * FROM transaksi WHERE no_nota = '$nota'");
$tx = mysqli_fetch_assoc($q_tx);

if (!$tx) {
    echo "Transaksi tidak ditemukan!";
    exit;
}

$q_dt = mysqli_query($conn, "SELECT * FROM detail_transaksi WHERE no_nota = '$nota'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi - <?= $tx['no_nota'] ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-weight: bold; width: 280px; max-width: 100%; margin: 0 auto; padding: 8px; color:#000; background:#fff; }
        @page { size: 58mm auto; margin: 2mm; }
        @media print { body { width: 54mm; margin:0; padding:0; } }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { font-size: 12px; }
        .btn-print { display: block; width: 100%; box-sizing:border-box; padding: 10px; background: #000; color: #fff; text-align: center; text-decoration: none; font-weight: bold; margin-top: 10px; border:0; border-radius:6px; cursor:pointer; font-size:14px; }
        .print-help {font:12px Arial,sans-serif;font-weight:normal;background:#eef5ff;padding:9px;border-radius:6px;margin-top:12px;line-height:1.4}
        @media print { .btn-print,.print-help { display: none !important; } }
    </style>
</head>
<body>

<div class="text-center">
    <h2>BARNIK KARSIH</h2>
    <p>Jl. Kalender Raya - Karang Mukti-Karang Bahagia Kab. Bekasi <br>Telp: 0822-9750-8700</p>
</div>
<div class="line"></div>
<div>
    No Nota: <?= $tx['no_nota'] ?><br>
    Tanggal : <?= $tx['tanggal'] ?><br>
    Kasir   : <?= $tx['kasir'] ?>
</div>
<div class="line"></div>

<table>
    <?php while($dt = mysqli_fetch_assoc($q_dt)): ?>
    <tr>
        <td colspan="3"><?= $dt['nama_barang'] ?></td>
    </tr>
    <tr>
        <td><?= $dt['qty'] ?> x <?= number_format($dt['harga_jual']) ?></td>
        <td class="text-right"><?= number_format($dt['subtotal']) ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<div class="line"></div>

<table>
    <tr>
        <td>Total Belanja:</td>
        <td class="text-right">Rp <?= number_format($tx['total_belanja']) ?></td>
    </tr>
    <?php if($tx['diskon'] > 0): ?>
    <tr>
        <td>Diskon:</td>
        <td class="text-right">- Rp <?= number_format($tx['diskon']) ?></td>
    </tr>
    <?php endif; ?>
    <tr>
        <td><b>TOTAL AKHIR:</b></td>
        <td class="text-right"><b>Rp <?= number_format($tx['total_akhir']) ?></b></td>
    </tr>
    <tr>
        <td>Bayar:</td>
        <td class="text-right">Rp <?= number_format($tx['bayar']) ?></td>
    </tr>
    <tr>
        <td>Kembalian:</td>
        <td class="text-right">Rp <?= number_format($tx['kembalian']) ?></td>
    </tr>
</table>

<div class="line"></div>
<div class="text-center">
    <p>-- Terima Kasih Sudah belanja di "toko Karsih"--<br>Barang yang sudah dibeli tidak dapat ditukar</p>
</div>

<button type="button" class="btn-print" onclick="printAndroidBluetooth()">🖨️ CETAK STRUK BLUETOOTH / ANDROID</button>
<a href="javascript:window.print()" class="btn-print" style="background:#174ea6">Cetak / Simpan PDF</a>
<div class="print-help"><b>Petunjuk printer Bluetooth Android:</b><br>1. Aktifkan Bluetooth HP dan pasangkan (pairing) printer thermal.<br>2. Pasang/aktifkan aplikasi layanan cetak Bluetooth seperti RawBT atau layanan printer yang kompatibel.<br>3. Tekan tombol Cetak, lalu pilih printer/layanan tersebut pada dialog cetak Android.<br>Ukuran struk disiapkan untuk thermal 58 mm. Pilih 80 mm pada pengaturan printer bila diperlukan.</div>
<a href="kasir.php" class="btn-print" style="background: #555; margin-top: 5px;">KEMBALI KE KASIR</a>
<script>
function printAndroidBluetooth(){
  if (!window.matchMedia || !window.matchMedia('print').matches) {
    window.print();
  }
}
</script>

</body>
</html>
