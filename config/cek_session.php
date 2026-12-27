<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Deteksi otomatis apakah file yang memanggil berada di dalam folder /pages/
$inPages  = (basename(dirname($_SERVER['PHP_SELF'])) === 'pages');
$loginUrl = ($inPages ? '../' : '') . 'login.php';

// Batas waktu tidak aktif dalam detik (900 detik = 15 menit)
$batasIdle = 900;

// Sesuaikan nama session login kamu (misal: 'id_user', 'user_id', atau 'login')
if (!isset($_SESSION['id_user']) && !isset($_SESSION['login'])) {
    header("Location: $loginUrl");
    exit;
}

// Cek selisih waktu sejak aktivitas terakhir
if (isset($_SESSION['waktu_terakhir'])) {
    if ((time() - $_SESSION['waktu_terakhir']) > $batasIdle) {
        session_unset();
        session_destroy();
        header("Location: $loginUrl?pesan=timeout");
        exit;
    }
}

// Perbarui waktu aktivitas terakhir
$_SESSION['waktu_terakhir'] = time();
?>