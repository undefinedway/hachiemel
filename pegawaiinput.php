<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pegawai</title>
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
            <h3>Tambah Pegawai</h3>

            <form action="pegawaiinputaksi.php" method="post" class="transaksi-form">
                <div class="form-row">
                    <label for="nip">NIP</label>
                    <input type="text" id="nip" name="nip" required>
                </div>

                <div class="form-row">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" required>
                </div>

                <div class="form-row">
                    <label for="alamat">Alamat</label>
                    <input type="text" id="alamat" name="alamat" required>
                </div>

                <div class="form-row">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-row">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-row">
                    <label></label>
                    <button type="submit">Simpan</button>
                </div>
            </form>
        </td>
    </tr>

    <tr>
        <td colspan="2" class="footer">
            Sistem Informasi Toko
        </td>
    </tr>
</table>

</body>
</html>
