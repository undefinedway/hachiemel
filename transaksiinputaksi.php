
<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_barang = $_POST['id_barang'];
    $qty = (int) $_POST['qty'];
    $nip = $_POST['nip'];

    // Ambil data barang
    $stmt = mysqli_prepare($koneksi,
        "SELECT harga, stok FROM barang WHERE id_barang = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $id_barang);
    mysqli_stmt_execute($stmt);

    $hasil_barang = mysqli_stmt_get_result($stmt);
    $barang = mysqli_fetch_assoc($hasil_barang);

    if (!$barang) {
        die("Barang tidak ditemukan.");
    }

    // Cek stok
    if ($qty < 1 || $qty > $barang['stok']) {
        die("Quantity tidak valid atau stok tidak mencukupi.");
    }

    // Ambil data pegawai
    $stmt = mysqli_prepare($koneksi,
        "SELECT nama FROM pegawai WHERE nip = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $nip);
    mysqli_stmt_execute($stmt);

    $hasil_pegawai = mysqli_stmt_get_result($stmt);
    $pegawai = mysqli_fetch_assoc($hasil_pegawai);

    if (!$pegawai) {
        die("Pegawai tidak ditemukan.");
    }

    // Hitung harga
    $harga = (int) $barang['harga'];
    $harga_total = $harga * $qty;
    $nama = $pegawai['nama'];

    // Simpan transaksi
    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO transaksi
        (id_barang, harga, qty, harga_total, nip, nama)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "siiiss",
        $id_barang,
        $harga,
        $qty,
        $harga_total,
        $nip,
        $nama
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: transaksi.php?pesan=input");
        exit;
    } else {
        echo "Gagal menyimpan transaksi: " . mysqli_error($koneksi);
    }

} else {
    header("Location: transaksiinput.php");
    exit;
}
?>
