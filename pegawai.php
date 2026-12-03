<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pegawai</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>
    <table width="100%" border="0">

        <tr>
            <td colspan="2" class="header">
                <div class="header-content">
                    <button type="button" class="sidebar-toggle" onclick="document.body.classList.toggle('sidebar-collapsed')">☰</button>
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
                <a href="pegawaiinput.php">Input Data Pegawai</a>

                <h3>Daftar Pegawai</h3>

                <table width="100%" border="1">
                    <tr>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th colspan="2" class="aksi-header">Aksi</th>
                    </tr>

                    <?php
                    include "koneksi.php";

                    $data = mysqli_query($koneksi, "SELECT * FROM pegawai");

                    while ($tampil = mysqli_fetch_array($data)) {
                    ?>

                    <tr>
                        <td><?php echo $tampil['nip']; ?></td>
                        <td><?php echo $tampil['nama']; ?></td>
                        <td><?php echo $tampil['alamat']; ?></td>
                        <td><?php echo $tampil['username']; ?></td>
                        <td><?php echo $tampil['password']; ?></td>

                        <td class="aksi">
                            <a href="pegawaiedit.php?nip=<?php echo $tampil['nip']; ?>">Edit</a>
                        </td>

                        <td class="aksi">
                            <a href="pegawaihapus.php?nip=<?php echo $tampil['nip']; ?>">Hapus</a>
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