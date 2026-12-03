<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Transaksi</title>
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
                <a href="transaksiinput.php">Input Data Transaksi</a>

                <h3>Daftar Transaksi</h3>

                <table width="100%" border="1">
                    <tr>
                        <th>ID Transaksi</th>
                        <th>ID Barang</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Harga Total</th>
                        <th>NIP</th>
                    </tr>

                    <?php
                    include "koneksi.php";

                    $data = mysqli_query($koneksi, "SELECT * FROM transaksi");

                    while ($tampil = mysqli_fetch_array($data)) {
                    ?>

                    <tr>
                        <td><?php echo $tampil['id_transaksi']; ?></td>
                        <td><?php echo $tampil['id_barang']; ?></td>
                        <td><?php echo $tampil['harga']; ?></td>
                        <td><?php echo $tampil['qty']; ?></td>
                        <td><?php echo $tampil['harga_total']; ?></td>
                        <td><?php echo $tampil['nip']; ?></td>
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