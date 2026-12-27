<?php
require_once '../config/cek_session.php';
require_once '../config/koneksi.php';

$idUser = (int)($_SESSION['id_user'] ?? 0);
if ($idUser <= 0) {
    header("Location: ../login.php");
    exit;
}

// 1. PROSES UPDATE EMAIL
if (isset($_POST['update_email'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['pesan_error'] = "Format email tidak valid.";
        header("Location: ../pages/profile.php");
        exit;
    }

    // Pastikan email belum dipakai akun lain
    $cek = mysqli_query($conn, "SELECT id_user FROM users WHERE email = '$email' AND id_user != $idUser LIMIT 1");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['pesan_error'] = "Email tersebut sudah digunakan oleh akun lain.";
        header("Location: ../pages/profile.php");
        exit;
    }

    // Ambil email lama & role user sebelum di-update (untuk sinkronisasi ke tabel teknisi)
    $qLama     = mysqli_query($conn, "SELECT email, role FROM users WHERE id_user = $idUser LIMIT 1");
    $dLama     = mysqli_fetch_assoc($qLama);
    $emailLama = mysqli_real_escape_string($conn, $dLama['email'] ?? '');

    if (mysqli_query($conn, "UPDATE users SET email = '$email' WHERE id_user = $idUser")) {
        // Sinkronisasi email ke tabel teknisi
        // Jika di tabel teknisi ada kolom email yang sama dengan email lama, ikut di-update
        if ($emailLama !== '') {
            mysqli_query($conn, "UPDATE teknisi SET email = '$email' WHERE email = '$emailLama'");
        }

        $_SESSION['pesan_sukses'] = "Email berhasil diperbarui.";
    } else {
        $_SESSION['pesan_error'] = "Gagal memperbarui email.";
    }
    header("Location: ../pages/profile.php");
    exit;
}

// 2. PROSES GANTI PASSWORD
if (isset($_POST['update_password'])) {
    $passLama = $_POST['password_lama'];
    $passBaru = $_POST['password_baru'];
    $konfirm  = $_POST['konfirmasi_password'];

    if ($passBaru !== $konfirm) {
        $_SESSION['pesan_error'] = "Konfirmasi password baru tidak cocok.";
        header("Location: ../pages/profile.php");
        exit;
    }

    if (strlen($passBaru) < 6) {
        $_SESSION['pesan_error'] = "Password baru minimal 6 karakter.";
        header("Location: ../pages/profile.php");
        exit;
    }

    $q = mysqli_query($conn, "SELECT password FROM users WHERE id_user = $idUser LIMIT 1");
    $d = mysqli_fetch_assoc($q);

    // Cek password lama (mendukung password_hash maupun plain text lama jika belum di-hash)
    $cocok = false;
    if ($d) {
        if (password_verify($passLama, $d['password']) || $passLama === $d['password']) {
            $cocok = true;
        }
    }

    if (!$cocok) {
        $_SESSION['pesan_error'] = "Password lama salah.";
        header("Location: ../pages/profile.php");
        exit;
    }

    $hashBaru = password_hash($passBaru, PASSWORD_DEFAULT);
    if (mysqli_query($conn, "UPDATE users SET password = '$hashBaru' WHERE id_user = $idUser")) {
        $_SESSION['pesan_sukses'] = "Password berhasil diganti.";
    } else {
        $_SESSION['pesan_error'] = "Gagal mengganti password.";
    }
    header("Location: ../pages/profile.php");
    exit;
}

header("Location: ../pages/profile.php");
exit;