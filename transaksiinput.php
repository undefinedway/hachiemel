<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="css/form.css">
</head>

<body>

    <main class="form-card">
        <h1>Tambah Transaksi</h1>
        <p>Isi data transaksi pada form berikut.</p>

        <form action="transaksiinputaksi.php" method="post">

            <label for="id_transaksi">ID Transaksi</label>
            <input type="text" id="id_transaksi" name="id_transaksi" required>

            <label for="id_barang">ID Barang</label>
            <input type="text" id="id_barang" name="id_barang" required>

            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" required>

            <label for="qty">QTY</label>
            <input type="number" id="qty" name="qty" required>

            <label for="harga_total">Harga Total</label>
            <input type="number" id="harga_total" name="harga_total" required>

            <label for="nip">NIP</label>
            <input type="text" id="nip" name="nip" required>

            <input type="submit" value="Simpan">

        </form>
    </main>

</body>
</html>
