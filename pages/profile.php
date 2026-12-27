<?php
require_once '../config/cek_session.php';
require_once '../config/koneksi.php';

$pageTitle = "Profil Saya";

$idUser = (int)($_SESSION['id_user'] ?? 0);
$qUser  = mysqli_query($conn, "SELECT id_user, username, email, role FROM users WHERE id_user = $idUser LIMIT 1");
$user   = mysqli_fetch_assoc($qUser);

if (!$user) {
    die("Data user dengan id_user = $idUser tidak ditemukan di tabel users. Error MySQL: " . mysqli_error($conn));
}

$namaTampil = $_SESSION['nama_lengkap'] ?? $user['username'];
$inisial    = strtoupper(substr($namaTampil, 0, 2));
$isAdmin    = (strtolower($user['role'] ?? '') === 'admin');

require_once '../layout/header.php';
?>

<style>
  .profile-grid {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 20px;
    align-items: start;
  }
  @media (max-width: 900px) {
    .profile-grid {
      grid-template-columns: 1fr;
    }
  }
  .p-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    overflow: hidden;
  }
  .p-banner {
    height: 82px;
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
  }
  .p-avatar-wrap {
    text-align: center;
    margin-top: -42px;
    padding: 0 20px 24px;
  }
  .p-avatar {
    width: 84px;
    height: 84px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #fff;
    font-size: 28px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 4px solid #fff;
    box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25);
  }
  .p-name {
    margin: 12px 0 4px;
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
  }
  .p-username {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 12px;
  }
  .p-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    background: <?= $isAdmin ? '#dbeafe' : '#dcfce7' ?>;
    color: <?= $isAdmin ? '#1d4ed8' : '#15803d' ?>;
  }
  .p-info-list {
    margin-top: 20px;
    border-top: 1px solid #f1f5f9;
    padding-top: 16px;
    text-align: left;
    font-size: 13px;
  }
  .p-info-item {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    color: #475569;
  }
  .p-info-item strong {
    color: #0f172a;
  }
  .p-section-head {
    padding: 16px 22px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .p-section-head h3 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
  }
  .p-section-head p {
    margin: 2px 0 0;
    font-size: 12px;
    color: #64748b;
  }
  .p-section-body {
    padding: 20px 22px;
  }
  .p-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }
  @media (max-width: 640px) {
    .p-grid-2 {
      grid-template-columns: 1fr;
    }
  }
  .p-input-group {
    position: relative;
  }
  .p-input-group .form-control {
    padding-right: 40px;
  }
  .p-eye-btn {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    color: #64748b;
    padding: 4px;
    font-size: 12px;
    font-weight: 600;
  }
  .p-eye-btn:hover {
    color: #0f172a;
  }
  .p-actions {
    margin-top: 16px;
    display: flex;
    justify-content: flex-end;
  }
  .p-alert {
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 18px;
    font-size: 13.5px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .p-alert-success {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
  }
  .p-alert-error {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fca5a5;
  }
  .p-stack {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }
</style>

<?php if (isset($_SESSION['pesan_sukses'])): ?>
  <div class="p-alert p-alert-success">
    <span>✅</span>
    <span><?= htmlspecialchars($_SESSION['pesan_sukses']); unset($_SESSION['pesan_sukses']); ?></span>
  </div>
<?php endif; ?>

<?php if (isset($_SESSION['pesan_error'])): ?>
  <div class="p-alert p-alert-error">
    <span>⚠️</span>
    <span><?= htmlspecialchars($_SESSION['pesan_error']); unset($_SESSION['pesan_error']); ?></span>
  </div>
<?php endif; ?>

<div class="profile-grid">
  <!-- KOLOM KIRI: KARTU PROFIL -->
  <div class="p-card">
    <div class="p-banner"></div>
    <div class="p-avatar-wrap">
      <div class="p-avatar"><?= htmlspecialchars($inisial) ?></div>
      <h2 class="p-name"><?= htmlspecialchars($namaTampil) ?></h2>
      <div class="p-username">@<?= htmlspecialchars($user['username']) ?></div>
      <span class="p-badge"><?= htmlspecialchars(ucfirst($user['role'] ?? 'User')) ?></span>

      <div class="p-info-list">
        <div class="p-info-item">
          <span>Status Akun</span>
          <strong style="color:#16a34a;">● Aktif</strong>
        </div>
        <div class="p-info-item">
          <span>Email</span>
          <strong style="max-width:165px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
            <?= !empty($user['email']) ? htmlspecialchars($user['email']) : '<span style="color:#ef4444;">Belum diisi</span>' ?>
          </strong>
        </div>
      </div>
    </div>
  </div>

  <!-- KOLOM KANAN: FORM PENGATURAN -->
  <div class="p-stack">
    <!-- FORM 1: EMAIL -->
    <div class="p-card">
      <div class="p-section-head">
        <div>
          <h3>Informasi Akun &amp; Email</h3>
          <p>Email aktif digunakan untuk menerima tautan reset jika lupa password.</p>
        </div>
      </div>
      <div class="p-section-body">
        <form action="../proses/proses_profile.php" method="POST">
          <div class="p-grid-2" style="margin-bottom: 14px;">
            <div class="form-group">
              <label class="form-label">Username</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled style="background:#f8fafc; color:#64748b;">
            </div>
            <div class="form-group">
              <label class="form-label">Role / Jabatan</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars(ucfirst($user['role'] ?? '-')) ?>" disabled style="background:#f8fafc; color:#64748b;">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Email Aktif *</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" placeholder="contoh@email.com" required>
          </div>

          <div class="p-actions">
            <button type="submit" name="update_email" class="btn btn-primary" style="padding: 9px 20px; border-radius: 8px;">
              Simpan Email
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- FORM 2: GANTI PASSWORD -->
    <div class="p-card">
      <div class="p-section-head">
        <div>
          <h3>Keamanan &amp; Password</h3>
          <p>Gunakan minimal 6 karakter kombinasi huruf dan angka agar lebih aman.</p>
        </div>
      </div>
      <div class="p-section-body">
        <form action="../proses/proses_profile.php" method="POST">
          <div class="form-group" style="margin-bottom: 14px;">
            <label class="form-label">Password Lama *</label>
            <div class="p-input-group">
              <input type="password" id="pass_lama" name="password_lama" class="form-control" placeholder="Masukkan password saat ini" required>
              <button type="button" class="p-eye-btn" onclick="togglePass('pass_lama', this)">Lihat</button>
            </div>
          </div>

          <div class="p-grid-2">
            <div class="form-group">
              <label class="form-label">Password Baru *</label>
              <div class="p-input-group">
                <input type="password" id="pass_baru" name="password_baru" class="form-control" placeholder="Minimal 6 karakter" minlength="6" required>
                <button type="button" class="p-eye-btn" onclick="togglePass('pass_baru', this)">Lihat</button>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Konfirmasi Password Baru *</label>
              <div class="p-input-group">
                <input type="password" id="pass_konfirm" name="konfirmasi_password" class="form-control" placeholder="Ulangi password baru" minlength="6" required>
                <button type="button" class="p-eye-btn" onclick="togglePass('pass_konfirm', this)">Lihat</button>
              </div>
            </div>
          </div>

          <div class="p-actions">
            <button type="submit" name="update_password" class="btn btn-primary" style="padding: 9px 20px; border-radius: 8px;">
              Ganti Password
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function togglePass(id, btn) {
  const input = document.getElementById(id);
  if (input.type === 'password') {
    input.type = 'text';
    btn.textContent = 'Tutup';
  } else {
    input.type = 'password';
    btn.textContent = 'Lihat';
  }
}
</script>

<?php require_once '../layout/footer.php'; ?>