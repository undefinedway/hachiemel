<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="css/form.css">
</head>

<body>

    <main class="form-card"> <!-- ini buat card form -->
        <h1>Tambah Barang</h1>
        <p>Isi data barang pada form berikut.</p>

        <form action="baranginputaksi.php" method="post">

            <label for="id_barang">ID Barang</label>
            <input type="text" id="id_barang" name="id_barang" required>

            <label for="nama_barang">Nama Barang</label>
            <input type="text" id="nama_barang" name="nama_barang" required>

            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" required>

            <label for="stok">Stok Barang</label>
            <input type="number" id="stok" name="stok" required>

            <input type="submit" value="Simpan">

        </form>
    </main>

</body>
</html>
