<?php
require_once '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_sparepart']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga    = (float)$_POST['harga'];
    $stok     = (int)$_POST['stok'];

    mysqli_query($conn, "INSERT INTO sparepart (nama_sparepart, kategori, stok, harga) VALUES ('$nama', '$kategori', $stok, $harga)");
    header("Location: ../pages/stok-sparepart.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];

    // Cek apakah sparepart sudah pernah dipakai di detail_servis
    $cek = mysqli_query($conn, "SELECT COUNT(*) AS total FROM detail_servis WHERE id_sparepart = $id");
    $dataCek = mysqli_fetch_assoc($cek);

    if ($dataCek['total'] > 0) {
        echo "<script>
                alert('Gagal menghapus! Sparepart ini sudah pernah dipakai dalam transaksi servis. Silakan ubah stoknya menjadi 0 saja jika sudah tidak tersedia.');
                window.location = '../pages/stok-sparepart.php';
              </script>";
        exit;
    }

    mysqli_query($conn, "DELETE FROM sparepart WHERE id_sparepart = $id");
    header("Location: ../pages/stok-sparepart.php");
    exit;
}

// Tambah stok +1
if (isset($_GET['tambah'])) {
    $id = (int) $_GET['tambah'];
    mysqli_query($conn, "UPDATE sparepart SET stok = stok + 1 WHERE id_sparepart = $id");
    header("Location: ../pages/stok-sparepart.php");
    exit;
}

// Kurangi stok -1 (tidak boleh kurang dari 0)
if (isset($_GET['kurang'])) {
    $id = (int) $_GET['kurang'];
    mysqli_query($conn, "UPDATE sparepart SET stok = GREATEST(stok - 1, 0) WHERE id_sparepart = $id");
    header("Location: ../pages/stok-sparepart.php");
    exit;
}
?>