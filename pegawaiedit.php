<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pegawai</title>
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
            <h3>Edit Pegawai</h3>
            <form action="pegawaieditaksi.php" method="post" class="transaksi-form">
                <?php
                include "koneksi.php";
                $nip = $_GET['nip'];
                $query_mysql = mysqli_query($koneksi, "SELECT * FROM pegawai WHERE nip='$nip'");
                $nomor = 1;
                while ($data = mysqli_fetch_array($query_mysql)) {
                ?>
                <input type="hidden" name="nip" value="<?php echo $data['nip']; ?>">
                <div class="form-row">
                    <label for="nama">Nama Pegawai</label>
                    <input type="text" id="nama" name="nama" value="<?php echo $data['nama']; ?>">
                </div>
                <div class="form-row">
                    <label for="alamat">Alamat</label>
                    <input type="text" id="alamat" name="alamat" value="<?php echo $data['alamat']; ?>">
                </div>
                <div class="form-row">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo $data['username']; ?>">
                </div>
                <div class="form-row">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" value="<?php echo $data['password']; ?>">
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
