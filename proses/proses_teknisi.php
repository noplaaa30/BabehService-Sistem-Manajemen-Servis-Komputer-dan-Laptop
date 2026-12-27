<?php
require_once '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama_teknisi']));
    $keahlian = mysqli_real_escape_string($conn, trim($_POST['keahlian']));
    $hp       = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $status   = 'Aktif'; // Otomatis Aktif saat input teknisi baru

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);

    // 1. Cek apakah username sudah dipakai
    $cekUser = mysqli_query($conn, "SELECT id_user FROM users WHERE username = '$username' LIMIT 1");
    if (mysqli_num_rows($cekUser) > 0) {
        echo "<script>alert('Username sudah digunakan, silakan pilih username lain!'); window.location='../pages/data-teknisi.php';</script>";
        exit;
    }

    // 2. Simpan ke tabel teknisi
    $simpanTeknisi = mysqli_query($conn, "INSERT INTO teknisi (nama_teknisi, no_hp, email, keahlian, status) 
        VALUES ('$nama', '$hp', '$email', '$keahlian', '$status')");

    if ($simpanTeknisi) {
        // Ambil id_teknisi yang baru saja dibuat
        $id_teknisi_baru = mysqli_insert_id($conn);

        // 3. Otomatis buatkan akun login di tabel users
        mysqli_query($conn, "INSERT INTO users (username, password, nama_lengkap, email, role, id_teknisi)
            VALUES ('$username', '$password', '$nama', '$email', 'teknisi', $id_teknisi_baru)");

        header("Location: ../pages/data-teknisi.php");
        exit;
    }
}

// Ubah status teknisi langsung dari tabel (Aktif / Cuti / Nonaktif)
if (isset($_POST['ubah_status'])) {
    $id_teknisi = (int)$_POST['id_teknisi'];
    $status     = mysqli_real_escape_string($conn, trim($_POST['status']));

    mysqli_query($conn, "UPDATE teknisi SET status = '$status' WHERE id_teknisi = $id_teknisi");

    header("Location: ../pages/data-teknisi.php?pesan=status");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];

    // Hapus akun login teknisi di tabel users terlebih dahulu
    mysqli_query($conn, "DELETE FROM users WHERE id_teknisi = $id AND role = 'teknisi'");

    // Hapus data teknisi
    mysqli_query($conn, "DELETE FROM teknisi WHERE id_teknisi = '$id'");

    // Redirect kembali ke halaman data teknisi
    header("Location: ../pages/data-teknisi.php?pesan=hapus");
    exit;
}