<?php 
include 'koneksi.php';

$data_barang = mysqli_query($koneksi, "SELECT * FROM barang"); //ini buat nampilin data barang di select option
$data_pegawai = mysqli_query($koneksi, "SELECT * FROM pegawai"); //ini juga sm tapi nampilin data pegawai di select option
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Input Data Transaksi</title>

    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/form.css?v=10">
</head>

<body class="halaman-transaksi">

<table>
    <!-- HEADER -->
    <tr>
        <td colspan="2" class="header">
            <div class="header-content">
                <button class="sidebar-toggle"
                    onclick="document.body.classList.toggle('sidebar-collapsed')">
                    ☰
                </button> <!--ini button buat toggle sidebar-->

                <h2>Dashboard</h2>
            </div>
        </td>
    </tr>

    <tr>
        <!-- SIDEBAR -->
        <td class="sidebar">
            <h3>Menu Utama</h3>

            <ul>
                <li><a href="dashboard.html">Dashboard</a></li>
                <li><a href="barang.php">Data Barang</a></li>
                <li><a href="pegawai.php">Data Pegawai</a></li>
                <li><a href="transaksi.php">Data Transaksi</a></li>
            </ul>
        </td>

        <!-- CONTENT -->
        <td class="content">

            <h3>Input Data Transaksi</h3>

            <form action="transaksiinputaksi.php"
                  method="post"
                  class="transaksi-form"> <!--form buat input data transaksi-->

                <div class="form-row"> <!--ini buat row form biar sejajar ke samping-->
                    <label for="id_barang">Barang</label>

                    <select name="id_barang" id="id_barang" required>
                        <option value="">Pilih Barang</option>

                        <?php while ($barang = mysqli_fetch_assoc($data_barang)) { ?>
                            <option
                                value="<?= htmlspecialchars($barang['id_barang']); ?>"
                                data-harga="<?= $barang['harga']; ?>"
                                data-stok="<?= $barang['stok']; ?>">

                                <?= htmlspecialchars($barang['nama_barang']); ?> 
                                - Rp <?= number_format($barang['harga'], 0, ',', '.'); ?>
                                (Stok <?= $barang['stok']; ?>) 

                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-row">
                    <label for="harga">Harga Satuan</label>
                    <input type="number"
                           id="harga"
                           name="harga"
                           readonly
                           required>
                </div>

                <div class="form-row">
                    <label for="qty">Quantity</label>
                    <input type="number"
                           id="qty"
                           name="qty"
                           min="1"
                           value="1"
                           required>
                </div>

                <div class="form-row">
                    <label for="harga_total">Harga Total</label>
                    <input type="number"
                           id="harga_total"
                           name="harga_total"
                           readonly
                           required>
                </div>

                <div class="form-row">
                    <label for="nip">NIP</label>

                    <select name="nip" id="nip" required>
                        <option value="">Pilih Pegawai</option>

                        <?php while ($pegawai = mysqli_fetch_assoc($data_pegawai)) { ?>
                            <option value="<?= htmlspecialchars($pegawai['nip']); ?>">
                                <?= htmlspecialchars($pegawai['nama']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-row">
                    <label></label>
                    <button type="submit">Simpan</button>
                </div>

            </form>

        </td>
    </tr>

    <!-- FOOTER -->
    <tr>
        <td colspan="2" class="footer">
            Sistem Informasi Toko
        </td>
    </tr>

</table>

<script>
    const barang = document.getElementById('id_barang'); // ni buat select option barang
    const harga = document.getElementById('harga'); // ini buat input harga satuan
    const qty = document.getElementById('qty'); // ini buat input quantity
    const total = document.getElementById('harga_total'); // ini buat input harga total

    function hitungTotal() {
        const pilihan = barang.options[barang.selectedIndex];

        const hargaBarang = Number(pilihan.dataset.harga) || 0;
        const stok = Number(pilihan.dataset.stok) || 0;

        harga.value = hargaBarang;

        qty.max = stok || '';

        if (stok > 0 && Number(qty.value) > stok) {
            qty.value = stok;
        }

        total.value = hargaBarang * (Number(qty.value) || 0);
    }

    barang.addEventListener('change', hitungTotal);
    qty.addEventListener('input', hitungTotal);
</script>

</body>
</html>
