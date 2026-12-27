<?php
require_once '../config/cek_session.php';
// Proteksi khusus Admin
if (isset($_SESSION['role']) && $_SESSION['role'] === 'teknisi') {
  header("Location: data-servis.php");
  exit;
}

$pageTitle = "Data Teknisi Workshop";
require_once '../config/koneksi.php';

// Ambil data teknisi beserta username login-nya (jika sudah punya akun)
$result = mysqli_query($conn, "
  SELECT t.*, u.username 
  FROM teknisi t 
  LEFT JOIN users u ON u.id_teknisi = t.id_teknisi AND u.role = 'teknisi'
  ORDER BY t.id_teknisi DESC
");

require_once '../layout/header.php';
?>
<div class="grid grid-12">
  <div class="card col-span-4">
    <div class="card-header">
      <h2 class="card-title"><svg class="svg-icon"><use href="#ico-tech"></use></svg><span>Tambah Teknisi</span></h2>
    </div>
    <form action="../proses/proses_teknisi.php" method="POST">
      <div class="card-body">
        <div class="form-group">
          <label class="form-label">Nama Teknisi *</label>
          <input type="text" name="nama_teknisi" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Keahlian *</label>
          <input type="text" name="keahlian" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">No. HP *</label>
          <input type="text" name="no_hp" class="form-control">
        </div>
        <div class="form-group">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-control" placeholder="Contoh: budi@email.com" required>
        </div>

        <div class="section-divider">Akun Login Teknisi</div>

        <div class="form-group">
          <label class="form-label">Username Login *</label>
          <input type="text" name="username" class="form-control" placeholder="Contoh: budi" required>
        </div>
        <div class="form-group">
          <label class="form-label">Password Login *</label>
          <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
        </div>
      </div>
      <div class="card-footer">
        <button type="submit" name="simpan" class="btn btn-primary btn-block">Simpan Teknisi</button>
      </div>
    </form>
  </div>

  <!-- Pembungkus col-span-8 terpisah dari class card -->
  <div class="col-span-8">
    <div class="card">
      <div class="card-header">
        <h2 class="card-title">Daftar Teknisi Workshop</h2>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table style="font-size: 13px; width: 100%;">
            <thead>
              <tr>
                <th style="padding: 8px 6px;">Nama Teknisi</th>
                <th style="padding: 8px 6px;">Username</th>
                <th style="padding: 8px 6px;">Keahlian</th>
                <th style="padding: 8px 6px;">Kontak HP</th>
                <th style="padding: 8px 6px;">Email</th>
                <th class="text-center" style="padding: 8px 6px;">Status</th>
                <th class="text-center" style="padding: 8px 6px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($t = mysqli_fetch_assoc($result)): 
                $st = strtolower($t['status']);
                $stClass = $st === 'aktif' ? 'st-selesai' : ($st === 'cuti' ? 'st-proses' : 'st-menunggu');
              ?>
              <tr>
                <td style="padding: 8px 6px;"><div class="font-bold"><?= htmlspecialchars($t['nama_teknisi']) ?></div></td>
                <td style="padding: 8px 6px;">
                  <?php if (!empty($t['username'])): ?>
                    <span class="badge-chip" style="font-size: 12px; padding: 2px 6px;"><?= htmlspecialchars($t['username']) ?></span>
                  <?php else: ?>
                    <span class="text-muted small">-</span>
                  <?php endif; ?>
                </td>
                <td style="padding: 8px 6px;"><?= htmlspecialchars($t['keahlian']) ?></td>
                <td class="font-bold" style="padding: 8px 6px; white-space: nowrap;"><?= htmlspecialchars($t['no_hp'] ?? '-') ?></td>
                <td style="padding: 8px 6px; word-break: break-all; max-width: 140px; font-size: 12px;"><?= htmlspecialchars($t['email'] ?? '-') ?></td>
                <td class="text-center" style="padding: 8px 6px;">
                  <form action="../proses/proses_teknisi.php" method="POST" style="margin:0;">
                    <input type="hidden" name="id_teknisi" value="<?= $t['id_teknisi'] ?>">
                    <input type="hidden" name="ubah_status" value="1">
                    <select name="status" onchange="this.form.submit()" class="status-pill <?= $stClass ?>" style="border:none; cursor:pointer; outline:none; font-weight:600; padding:3px 6px; font-size:12px;">
                      <option value="aktif" <?= $st === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                      <option value="cuti" <?= $st === 'cuti' ? 'selected' : '' ?>>Cuti</option>
                      <option value="nonaktif" <?= $st === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                  </form>
                </td>
                <td class="text-center" style="padding: 8px 6px; white-space: nowrap;">
                  <a href="../proses/proses_teknisi.php?hapus=<?= $t['id_teknisi'] ?>"
                    onclick="bukaModal(event, 'Hapus Teknisi', 'Hapus teknisi beserta akun loginnya?', 'Ya, Hapus', '#dc2626')"
                    class="btn btn-xs btn-danger-soft btn-icon-delete"
                    title="Hapus"
                    aria-label="Hapus">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="3 6 5 6 21 6"></polyline>
                      <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                      <path d="M10 11v6"></path>
                      <path d="M14 11v6"></path>
                      <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                    </svg>
                  </a>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once '../layout/footer.php'; ?>