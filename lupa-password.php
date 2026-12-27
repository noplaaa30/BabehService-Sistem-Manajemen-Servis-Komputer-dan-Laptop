<?php

// ini_set('display_errors', 1);
// error_reporting(E_ALL);
session_start();
require_once 'config/koneksi.php';

// Panggil PHPMailer (sesuaikan path jika folder PHPMailer kamu berbeda)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'PHPMailer/src/Exception.php';
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';

// Jika sudah login, arahkan sesuai role
if (isset($_SESSION['id_user'])) {
  if (isset($_SESSION['role']) && $_SESSION['role'] === 'teknisi') {
    header("Location: pages/data-servis.php");
  } else {
    header("Location: index.php");
  }
  exit;
}

// Reset alur jika user klik "Ulangi"
if (isset($_GET['reset'])) {
  unset($_SESSION['reset_step'], $_SESSION['reset_user_id'], $_SESSION['reset_email'], $_SESSION['reset_otp'], $_SESSION['reset_otp_exp']);
  header("Location: lupa-password.php");
  exit;
}

$step  = $_SESSION['reset_step'] ?? 1;
$error = '';
$info  = '';

// Fungsi menyamarkan email untuk tampilan (contoh: na***@gmail.com)
function maskEmail($email) {
  $parts = explode('@', $email);
  if (count($parts) !== 2) return $email;
  $name = $parts[0];
  $domain = $parts[1];
  $show = substr($name, 0, min(2, strlen($name)));
  return $show . str_repeat('*', max(3, strlen($name) - 2)) . '@' . $domain;
}

// Fungsi kirim email OTP via SMTP cPanel
function kirimEmailOTP($emailTujuan, $username, $otp) {
  $mail = new PHPMailer(true);
  try {
    $mail->isSMTP();
    $mail->Host       = 'nilou.kawaiihost.net';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'babehservice@babehservice.my.id';
    $mail->Password   = 'Rizky123_'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Gunakan TLS port 587 biar tidak muter lama
    $mail->Port       = 587;
    $mail->Timeout    = 10; // Batas tunggu 10 detik
    $mail->SMTPOptions = array(
      'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
      )
    );

    $mail->setFrom('babehservice@babehservice.my.id', 'BabehServis');
    $mail->addAddress($emailTujuan, $username);

    $mail->isHTML(true);
    $mail->Subject = 'Kode OTP Reset Password - BabehServis';
    $mail->Body    = "
      <div style='font-family: Arial, sans-serif; max-width: 480px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;'>
        <div style='background: #0f172a; color: #ffffff; padding: 18px 20px; text-align: center;'>
          <h2 style='margin: 0; font-size: 18px;'>Reset Password BabehServis</h2>
        </div>
        <div style='padding: 20px; color: #334155; font-size: 14px; line-height: 1.6;'>
          <p>Halo <strong>" . htmlspecialchars($username) . "</strong>,</p>
          <p>Berikut adalah 6 digit kode OTP untuk mereset password akun Anda:</p>
          <div style='background: #f1f5f9; border-radius: 8px; padding: 14px; text-align: center; font-size: 28px; font-weight: bold; letter-spacing: 6px; color: #0369a1; margin: 16px 0;'>
            $otp
          </div>
          <p style='font-size: 12px; color: #64748b;'>Kode ini berlaku selama 10 menit. Abaikan email ini jika Anda tidak merasa meminta reset password.</p>
        </div>
      </div>
    ";
    $mail->AltBody = "Kode OTP Reset Password BabehServis Anda adalah: $otp (berlaku 10 menit).";

    $mail->send();
    return ['status' => true, 'pesan' => ''];
  } catch (Exception $e) {
    return ['status' => false, 'pesan' => $mail->ErrorInfo];
  }
}

// ==========================================
// TAHAP 1: CEK USERNAME & EMAIL, KIRIM OTP
// ==========================================
if (isset($_POST['kirim_otp'])) {
  $username = mysqli_real_escape_string($conn, trim($_POST['username']));
  $email    = mysqli_real_escape_string($conn, trim($_POST['email']));

  $q = mysqli_query($conn, "SELECT id_user, username, email FROM users WHERE username = '$username' AND email = '$email' LIMIT 1");
  if ($user = mysqli_fetch_assoc($q)) {
    $otp = (string) rand(100000, 999999);

    $kirim = kirimEmailOTP($user['email'], $user['username'], $otp);
    if ($kirim['status']) {
      $_SESSION['reset_step']    = 2;
      $_SESSION['reset_user_id'] = $user['id_user'];
      $_SESSION['reset_email']   = $user['email'];
      $_SESSION['reset_otp']     = $otp;
      $_SESSION['reset_otp_exp'] = time() + 600; // Berlaku 10 menit

      $step = 2;
      $info = "Kode OTP telah dikirim ke email " . maskEmail($user['email']) . ". Cek Inbox atau folder Spam.";
    } else {
      $error = "Gagal mengirim email OTP: " . $kirim['pesan'];
    }
  } else {
    $error = "Username dan email tidak cocok atau tidak ditemukan.";
  }
}

// ==========================================
// TAHAP 2: VERIFIKASI KODE OTP
// ==========================================
if (isset($_POST['verifikasi_otp'])) {
  $inputOtp = trim($_POST['otp']);

  if (!isset($_SESSION['reset_otp'], $_SESSION['reset_otp_exp'])) {
    $error = "Sesi OTP sudah berakhir. Silakan ulangi dari awal.";
    $step = 1;
    $_SESSION['reset_step'] = 1;
  } elseif (time() > $_SESSION['reset_otp_exp']) {
    $error = "Kode OTP sudah kadaluarsa. Silakan kirim ulang OTP.";
    $step = 1;
    $_SESSION['reset_step'] = 1;
  } elseif ($inputOtp !== $_SESSION['reset_otp']) {
    $error = "Kode OTP yang Anda masukkan salah.";
    $step = 2;
  } else {
    $_SESSION['reset_step'] = 3;
    $step = 3;
    $info = "OTP berhasil diverifikasi. Silakan buat password baru Anda.";
  }
}

// ==========================================
// TAHAP 3: SIMPAN PASSWORD BARU
// ==========================================
if (isset($_POST['simpan_password'])) {
  $pwBaru       = trim($_POST['password_baru']);
  $pwKonfirmasi = trim($_POST['konfirmasi_password']);

  if (!isset($_SESSION['reset_user_id']) || ($_SESSION['reset_step'] ?? 1) !== 3) {
    $error = "Akses tidak valid. Silakan ulangi proses reset password.";
    $step = 1;
    $_SESSION['reset_step'] = 1;
  } elseif (strlen($pwBaru) < 6) {
    $error = "Password baru minimal 6 karakter.";
    $step = 3;
  } elseif ($pwBaru !== $pwKonfirmasi) {
    $error = "Konfirmasi password tidak cocok.";
    $step = 3;
  } else {
    $userId = (int) $_SESSION['reset_user_id'];
    $hash   = password_hash($pwBaru, PASSWORD_DEFAULT);

    mysqli_query($conn, "UPDATE users SET password = '$hash' WHERE id_user = $userId");

    // Bersihkan session reset
    unset($_SESSION['reset_step'], $_SESSION['reset_user_id'], $_SESSION['reset_email'], $_SESSION['reset_otp'], $_SESSION['reset_otp_exp']);

    header("Location: login.php?pesan=reset_sukses");
    exit;
  }
}

// Judul sub-header dinamis sesuai tahap
$subtitles = [
  1 => 'Masukkan username & email terdaftar Anda',
  2 => 'Masukkan 6 digit kode OTP verifikasi',
  3 => 'Buat password baru untuk akun Anda'
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password — BabehServis</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .login-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background:
        linear-gradient(rgba(2, 6, 23, 0.62), rgba(2, 6, 23, 0.62)),
        url('assets/bg.png') center / cover no-repeat fixed;
    }

    .login-card {
      width: 100%;
      max-width: 390px;
      background: #ffffff !important;
      border: 1px solid rgba(148, 163, 184, 0.35);
      border-radius: 12px;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
      overflow: hidden;
    }

    .login-head {
      background: linear-gradient(135deg, #0f172a 0%, #0369a1 100%) !important;
      color: #ffffff !important;
      padding: 24px 20px;
      text-align: center;
    }

    .login-head *,
    .login-title,
    .login-subtitle {
      color: #ffffff !important;
    }

    .login-icon {
      width: 50px;
      height: 50px;
      margin: 0 auto 12px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.25);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-title {
      font-size: 20px;
      margin: 0 0 4px;
    }

    .login-subtitle {
      font-size: 13px;
      margin: 0;
      opacity: 0.88;
    }

    .alert-box {
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 13px;
      margin-bottom: 14px;
      line-height: 1.45;
    }

    .alert-error {
      background: #fee2e2;
      border: 1px solid #fca5a5;
      color: #b91c1c;
    }

    .alert-success {
      background: #dcfce7;
      border: 1px solid #86efac;
      color: #166534;
    }

    .footer-link-wrap {
      text-align: center;
      margin-top: 18px;
      padding-top: 14px;
      border-top: 1px solid #e2e8f0;
    }

    .footer-link {
      font-size: 13px;
      color: #0369a1;
      text-decoration: none;
      font-weight: 500;
    }

    .footer-link:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>

  <div class="login-wrapper">
    <div class="login-card">
      <div class="login-head">
        <div class="login-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
          </svg>
        </div>
        <h1 class="login-title">Reset Password</h1>
        <p class="login-subtitle"><?= $subtitles[$step] ?></p>
      </div>

      <div class="card-body" style="padding-bottom: 24px;">

        <?php if ($error !== ''): ?>
          <div class="alert-box alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($info !== ''): ?>
          <div class="alert-box alert-success"><?= htmlspecialchars($info) ?></div>
        <?php endif; ?>

        <?php if ($step === 1): ?>
          <!-- FORM TAHAP 1: USERNAME + EMAIL -->
          <form method="POST">
            <div class="form-group">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" placeholder="Masukkan username Anda" required autofocus>
            </div>

            <div class="form-group">
              <label class="form-label">Email Terdaftar</label>
              <input type="email" name="email" class="form-control" placeholder="Contoh: budi@gmail.com" required>
            </div>

            <button type="submit" name="kirim_otp" class="btn btn-primary btn-block" style="padding: 10px 14px; margin-top: 8px; border-radius: 8px; font-weight: 600;">
              Kirim Kode OTP
            </button>
          </form>

          <div class="footer-link-wrap">
            <a href="login.php" class="footer-link">← Kembali ke Login</a>
          </div>

        <?php elseif ($step === 2): ?>
          <!-- FORM TAHAP 2: VERIFIKASI OTP -->
          <form method="POST">
            <div class="form-group">
              <label class="form-label">Kode OTP (6 Digit)</label>
              <input type="text" name="otp" class="form-control" placeholder="Masukkan 6 digit kode OTP" maxlength="6" pattern="\d{6}" style="text-align: center; font-size: 18px; letter-spacing: 4px; font-weight: 600;" required autofocus>
            </div>

            <button type="submit" name="verifikasi_otp" class="btn btn-primary btn-block" style="padding: 10px 14px; margin-top: 8px; border-radius: 8px; font-weight: 600;">
              Verifikasi Kode
            </button>
          </form>

          <div class="footer-link-wrap">
            <a href="lupa-password.php?reset=1" class="footer-link">Ganti Username / Kirim Ulang OTP</a>
          </div>

        <?php elseif ($step === 3): ?>
          <!-- FORM TAHAP 3: PASSWORD BARU + KONFIRMASI -->
          <form method="POST">
            <div class="form-group">
              <label class="form-label">Password Baru</label>
              <input type="password" name="password_baru" class="form-control" placeholder="Minimal 6 karakter" minlength="6" required autofocus>
            </div>

            <div class="form-group">
              <label class="form-label">Konfirmasi Password Baru</label>
              <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password baru" minlength="6" required>
            </div>

            <button type="submit" name="simpan_password" class="btn btn-primary btn-block" style="padding: 10px 14px; margin-top: 8px; border-radius: 8px; font-weight: 600;">
              Simpan Password Baru
            </button>
          </form>

          <div class="footer-link-wrap">
            <a href="lupa-password.php?reset=1" class="footer-link">Batalkan & Kembali</a>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </div>

</body>

</html>