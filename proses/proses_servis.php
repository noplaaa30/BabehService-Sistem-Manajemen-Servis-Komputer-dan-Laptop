<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once '../config/koneksi.php';
require_once '../models/servis.php';

if (isset($_POST['simpan_servis'])) {
    $servisObj = new Servis($conn);
    $servisObj->simpan($_POST);
    header("Location: ../pages/data-servis.php");
    exit;
}

if (isset($_POST['id_servis'], $_POST['status'])) {
    $id = (int)$_POST['id_servis'];
    $st = mysqli_real_escape_string($conn, $_POST['status']);
    $tglSelesai = ($st === 'Selesai' || $st === 'Diambil') ? "'" . date('Y-m-d H:i:s') . "'" : "NULL";
    mysqli_query($conn, "UPDATE servis SET status = '$st', tanggal_selesai = $tglSelesai WHERE id_servis = $id");
    header("Location: ../pages/data-servis.php");
    exit;
}

if (isset($_GET['lunas'], $_GET['jml'])) {
    $id  = (int)$_GET['lunas'];
    $jml = (float)$_GET['jml'];
    $cek = mysqli_query($conn, "SELECT id_pembayaran FROM pembayaran WHERE id_servis = $id");
    if (mysqli_num_rows($cek) === 0) {
        mysqli_query($conn, "INSERT INTO pembayaran (id_servis, jumlah_bayar, metode) VALUES ($id, $jml, 'Tunai')");
    }
    header("Location: ../pages/laporan-invoice.php?cetak=$id");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM servis WHERE id_servis = $id");
    header("Location: ../pages/data-servis.php");
    exit;
}
?>