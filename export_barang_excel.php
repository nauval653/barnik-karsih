<?php
require_once 'config.php';
check_login();

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Data_Barang_Barnik_Karsih_" . date('Y-m-d') . ".xls");

$result = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
?>
<table border="1">
    <thead>
        <tr style="background-color: #4f46e5; color: white;">
            <th>ID / Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Merek</th>
            <th>Vendor</th>
            <th>Stok</th>
            <th>Satuan</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Profit</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result)): 
            $profit = $row['harga_jual'] - $row['harga_beli'];
        ?>
        <tr>
            <td><?= $row['kode_barang'] ?></td>
            <td><?= $row['nama_barang'] ?></td>
            <td><?= $row['kategori'] ?></td>
            <td><?= $row['merek'] ?></td>
            <td><?= $row['vendor'] ?></td>
            <td><?= $row['stok'] ?></td>
            <td><?= $row['satuan'] ?></td>
            <td><?= $row['harga_beli'] ?></td>
            <td><?= $row['harga_jual'] ?></td>
            <td><?= $profit ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
