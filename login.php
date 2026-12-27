<?php
session_start();
require_once 'config/koneksi.php';

// Jika sudah login, langsung arahkan sesuai role
if (isset($_SESSION['id_user'])) {
  if (isset($_SESSION['role']) && $_SESSION['role'] === 'teknisi') {
    header("Location: pages/data-servis.php");
  } else {
    header("Location: index.php");
  }
  exit;
}

$error = '';
if (isset($_POST['login'])) {
  $username = mysqli_real_escape_string($conn, trim($_POST['username']));
  $password = trim($_POST['password']);

  $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' LIMIT 1");
  if ($user = mysqli_fetch_assoc($query)) {
    
    // Cocokkan password (mendukung teks biasa dari seeder maupun password_hash)
    if ($password === $user['password'] || password_verify($password, $user['password'])) {
      $_SESSION['id_user']      = $user['id_user'];
      $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
      $_SESSION['role']         = $user['role'];
      $_SESSION['id_teknisi']   = $user['id_teknisi'] ?? null;

      // Redirect sesuai role
      if ($user['role'] === 'teknisi') {
        header("Location: pages/data-servis.php");
      } else {
        header("Location: index.php");
      }
      exit;
    }
  }
  $error = "Username atau password salah!";
}

$timeoutAlert = (isset($_GET['pesan']) && $_GET['pesan'] === 'timeout');
$resetSukses = (isset($_GET['pesan']) && $_GET['pesan'] === 'reset_sukses');
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — BabehServis</title>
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

    .login-subtitle {
      opacity: 0.88;
    }

    .login-logo {
      width: 46px;
      height: 46px;
      margin: 0 auto 10px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.14) !important;
      border: 1px solid rgba(255, 255, 255, 0.25);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ffffff !important;
      flex-shrink: 0;
    }

    .alert-login {
      background-color: #f3f4f6;
      border: 1px solid #9ca3af;
      border-left: 4px solid #1f2937;
      color: #1f2937;
      padding: 10px 12px;
      border-radius: 6px;
      font-size: 13px;
      margin-bottom: 14px;
    }

    .alert-timeout {
      color: #b91c1c;
      background: #fee2e2;
      border: 1px solid #fca5a5;
      padding: 10px 12px;
      border-radius: 6px;
      margin-bottom: 12px;
      font-size: 13px;
    }

    .label-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 6px;
    }

    .forgot-link {
      font-size: 13px;
      color: #0369a1;
      text-decoration: none;
      font-weight: 500;
    }

    .forgot-link:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>

  <div class="login-wrapper">
    <div class="login-card">
      <div class="login-head">
        <div class="login-logo" style="background: transparent !important; border: none; padding: 0;">
          <img src="assets/babeh.png" alt="Logo Babeh Servis" style="width:180%; height:180%; object-fit:contain; border-radius:50%;">
        </div>
        <h1 class="login-title">Babeh<span>Service</span></h1>
        <p class="login-subtitle">Silakan masuk untuk mengelola workshop</p>
      </div>

      <form method="POST" class="card-body" style="padding-bottom: 24px;">
        <?php if ($timeoutAlert): ?>
          <div class="alert-timeout">
            Sesi Anda telah berakhir karena tidak ada aktivitas. Silakan login kembali.
          </div>
        <?php endif; ?>

        <?php if ($resetSukses): ?>
          <div class="alert-login" style="background:#dcfce7; border-color:#86efac; border-left-color:#16a34a; color:#166534;">
            Password berhasil diubah! Silakan login dengan password baru.
          </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
          <div class="alert-login"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="form-group">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
        </div>

        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
          <div style="text-align: right; margin-top: 6px;">
            <a href="lupa-password.php" class="forgot-link">Lupa Password?</a>
          </div>
        </div>

        <button type="submit" name="login" class="btn btn-primary btn-block" style="padding: 9px 14px; margin-top: 8px;">
          Masuk ke Sistem
        </button>
      </form>

    </div>
  </div>

</body>

</html>