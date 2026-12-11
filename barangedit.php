<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/form.css">
</head>
<body class="halaman-transaksi">
<table>
    <colgroup>
        <col style="width: 240px;">
        <col style="width: auto;">
    </colgroup>
    <tr>
        <td colspan="2" class="header">
            <div class="header-content">
                <h2>Dashboard</h2>
            </div>
        </td>
    </tr>
    <tr>
        <td class="sidebar">
            <h3>Menu Utama</h3>
            <ul>
                <li><a href="dashboard.html">Dashboard</a></li>
                <li><a href="barang.php">Data Barang</a></li>
                <li><a href="pegawai.php">Data Pegawai</a></li>
                <li><a href="transaksi.php">Data Transaksi</a></li>
            </ul>
        </td>
        <td class="content">
            <h3>Edit Barang</h3>
            <form action="barangeditaksi.php" method="post" class="transaksi-form">
                <?php
                include "koneksi.php";
                $id = $_GET['id'];
                $query_mysql = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
                $nomor = 1;
                while ($data = mysqli_fetch_array($query_mysql)) {
                ?>
                <input type="hidden" name="id_barang" value="<?php echo $data['id_barang']; ?>">
                <div class="form-row">
                    <label for="nama_barang">Nama Barang</label>
                    <input type="text" id="nama_barang" name="nama_barang" value="<?php echo $data['nama_barang']; ?>">
                </div>
                <div class="form-row">
                    <label for="harga">Harga Barang</label>
                    <input type="text" id="harga" name="harga" value="<?php echo $data['harga']; ?>">
                </div>
                <div class="form-row">
                    <label for="stok">Stok Barang</label>
                    <input type="text" id="stok" name="stok" value="<?php echo $data['stok']; ?>">
                </div>
                <div class="form-row">
                    <button type="submit">Simpan</button>
                </div>
                <?php
                }
                ?>
            </form>
        </td>
    </tr>
    <tr>
        <td colspan="2" class="footer">
            &copy; Asa
        </td>
    </tr>
</table>
</body>
</html>
