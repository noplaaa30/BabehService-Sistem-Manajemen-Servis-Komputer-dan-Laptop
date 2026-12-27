<?php
require_once '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $hp     = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    mysqli_query($conn, "INSERT INTO pelanggan (nama_pelanggan, no_hp, email, alamat) VALUES ('$nama', '$hp', '$email', '$alamat')");
    header("Location: ../pages/data-pelanggan.php");
    exit;
}

if (isset($_POST['update'])) {
  $id     = (int)$_POST['id_pelanggan'];
  $nama   = mysqli_real_escape_string($conn, trim($_POST['nama_pelanggan']));
  $no_hp  = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
  $email  = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
  $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat']));

  $query = "UPDATE pelanggan 
            SET nama_pelanggan = '$nama', 
                no_hp = '$no_hp', 
                email = '$email', 
                alamat = '$alamat' 
            WHERE id_pelanggan = $id";

  if (mysqli_query($conn, $query)) {
    header("Location: ../pages/data-pelanggan.php?status=updated");
  } else {
    header("Location: ../pages/data-pelanggan.php?status=gagal");
  }
  exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan = $id");
    header("Location: ../pages/data-pelanggan.php");
    exit;
}
?>