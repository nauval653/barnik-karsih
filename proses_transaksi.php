<?php
require_once 'config.php';
check_login();

if (isset($_POST['submit_transaksi'])) {
    $no_nota = mysqli_real_escape_string($conn, $_POST['no_nota']);
    $kasir = $_SESSION['username'];
    $total_belanja = (float)$_POST['total_belanja'];
    $diskon = (float)$_POST['diskon'];
    $total_akhir = (float)$_POST['total_akhir'];
    $bayar = (float)$_POST['bayar'];
    $kembalian = (float)$_POST['kembalian'];
    $cart_data = json_decode($_POST['cart_data'], true);

    if (!empty($cart_data)) {
        // Simpan Transaksi Utama
        $q_tx = "INSERT INTO transaksi (no_nota, kasir, total_belanja, diskon, total_akhir, bayar, kembalian) 
                 VALUES ('$no_nota', '$kasir', '$total_belanja', '$diskon', '$total_akhir', '$bayar', '$kembalian')";
        mysqli_query($conn, $q_tx);

        // Simpan Detail Transaksi & Potong Stok
        foreach ($cart_data as $item) {
            $kode = mysqli_real_escape_string($conn, $item['kode_barang']);
            $nama = mysqli_real_escape_string($conn, $item['nama_barang']);
            $harga_beli = (float)$item['harga_beli'];
            $harga_jual = (float)$item['harga_jual'];
            $qty = (int)$item['qty'];
            $subtotal = $harga_jual * $qty;
            $profit = ($harga_jual - $harga_beli) * $qty;

            $q_dt = "INSERT INTO detail_transaksi (no_nota, kode_barang, nama_barang, harga_beli, harga_jual, qty, subtotal, profit)
                     VALUES ('$no_nota', '$kode', '$nama', '$harga_beli', '$harga_jual', '$qty', '$subtotal', '$profit')";
            mysqli_query($conn, $q_dt);

            // Update Stok
            mysqli_query($conn, "UPDATE barang SET stok = stok - $qty WHERE kode_barang = '$kode'");
        }

        // Redirect ke Cetak Struk PDF/Print View
        header("Location: cetak_struk.php?nota=" . $no_nota);
        exit;
    }
}
header("Location: kasir.php");
exit;
?>
