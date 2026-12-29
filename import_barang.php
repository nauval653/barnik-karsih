<?php
require_once 'config.php';
check_login();

if (isset($_POST['import_data']) && isset($_FILES['file_import'])) {
    $filename = $_FILES['file_import']['tmp_name'];
    if ($_FILES['file_import']['size'] > 0) {
        $file = fopen($filename, "r");
        fgetcsv($file); // Skip Header Line
        while (($column = fgetcsv($file, 1000, ",")) !== FALSE) {
            if (count($column) >= 9) {
                $kode = mysqli_real_escape_string($conn, $column[0]);
                $nama = mysqli_real_escape_string($conn, $column[1]);
                $kategori = mysqli_real_escape_string($conn, $column[2]);
                $merek = mysqli_real_escape_string($conn, $column[3]);
                $vendor = mysqli_real_escape_string($conn, $column[4]);
                $stok = (int)$column[5];
                $satuan = mysqli_real_escape_string($conn, $column[6]);
                $harga_beli = (float)$column[7];
                $harga_jual = (float)$column[8];

                $query = "INSERT INTO barang (kode_barang, nama_barang, kategori, merek, vendor, stok, satuan, harga_beli, harga_jual)
                          VALUES ('$kode', '$nama', '$kategori', '$merek', '$vendor', '$stok', '$satuan', '$harga_beli', '$harga_jual')
                          ON DUPLICATE KEY UPDATE nama_barang='$nama', stok=stok+'$stok', harga_jual='$harga_jual'";
                mysqli_query($conn, $query);
            }
        }
        fclose($file);
    }
}
header("Location: barang.php");
exit;
?>
