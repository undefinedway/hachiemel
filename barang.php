<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>
    <table width="100%" border="0">

        <tr>
            <td colspan="2" class="header">
                <div class="header-content">
                    <button type="button" class="sidebar-toggle" onclick="document.body.classList.toggle('sidebar-collapsed')">☰</button> <!-- ini buat tombol toggle sidebar -->
                    <h2>Dashboard</h2>
                </div>
            </td>
        </tr>

        <tr>
            <td class="sidebar">
                <h3>Menu</h3>

                <ul>
                    <li><a href="dashboard.html">Dashboard</a></li>
                    <li><a href="barang.php">Barang</a></li>
                    <li><a href="pegawai.php">Pegawai</a></li>
                    <li><a href="transaksi.php">Transaksi</a></li>
                    <li><a href="login.html">Logout</a></li>
                </ul>
            </td>

            <td class="content">
                <a href="baranginput.php">Input Data Barang</a>

                <h3>Daftar Barang</h3>

                <table width="100%" border="1" class="data-barang">
                    <tr>
                        <th>Id Barang</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th colspan="2" class="aksi-header">Aksi</th>
                    </tr>

                    <?php
                    include "koneksi.php";

                    $data = mysqli_query($koneksi, "SELECT * FROM barang");

                    while ($tampil = mysqli_fetch_array($data)) {
                    ?>

                    <tr>
                        <td><?php echo $tampil['id_barang']; ?></td>
                        <td><?php echo $tampil['nama_barang']; ?></td>
                        <td>Rp <?php echo number_format($tampil['harga'], 0, ',', '.'); ?></td> <!-- ini buat format harga biar ada titiknya -->
                        <td><?php echo $tampil['stok']; ?></td>
                        <td class="aksi">
                            <a href="barangedit.php?id=<?php echo $tampil['id_barang']; ?>">Edit</a>
                        </td>
                        <td class="aksi">
                            <a href="baranghapus.php?id=<?php echo $tampil['id_barang']; ?>">Hapus</a>
                        </td>
                    </tr>

                    <?php
                    }
                    ?>

                </table>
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