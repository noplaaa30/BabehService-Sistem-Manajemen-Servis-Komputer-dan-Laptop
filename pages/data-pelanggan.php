<?php
ini_set('display_errors', 1); error_reporting(E_ALL);
require_once '../config/cek_session.php';
if (isset($_SESSION['role']) && $_SESSION['role'] === 'teknisi') {
  header("Location: data-servis.php");
  exit;
}

$pageTitle = "Data Pelanggan";
require_once '../config/koneksi.php';

// Cek apakah sedang dalam mode edit
$editData = null;
if (!empty($_GET['edit'])) {
  $idEdit = (int)$_GET['edit'];
  $qEdit  = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan = $idEdit");
  $editData = mysqli_fetch_assoc($qEdit);
}

$result = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
require_once '../layout/header.php';

// Mengubah nomor HP lokal (misal: 0812..., +62812..., 62-812)
// menjadi format internasional untuk WhatsApp (62812...).
function formatWaNumber($nomor) {
    // Hapus semua karakter selain angka
    $nomor = preg_replace('/[^0-9]/', '', $nomor);

    // Jika diawali 0, ubah jadi 62
    if (strpos($nomor, '0') === 0) {
        $nomor = '62' . substr($nomor, 1);
    } elseif (strpos($nomor, '62') !== 0) {
        // Jika belum diawali 62, tambahkan 62 di depan
        $nomor = '62' . $nomor;
    }

    return $nomor;
}
?>
<style>
  .contact-actions {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-left: 6px;
    vertical-align: middle;
  }

  .btn-contact {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 6px;
    text-decoration: none;
    transition: transform 0.15s ease, opacity 0.15s ease;
  }

  .btn-contact:hover {
    transform: translateY(-1px);
    opacity: 0.9;
  }

  .btn-wa {
    background-color: #dcfce7;
    color: #15803d;
  }

  .btn-contact svg {
    width: 14px;
    height: 14px;
    fill: currentColor;
  }

  .aksi-group {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
</style>

<div class="grid grid-12">
  <div class="card col-span-4">
    <div class="card-header">
      <h2 class="card-title">
        <svg class="svg-icon">
          <use href="#ico-users"></use>
        </svg>
        <span><?= $editData ? 'Edit Pelanggan' : 'Tambah Pelanggan' ?></span>
      </h2>
    </div>
    <form action="../proses/proses_pelanggan.php" method="POST">
      <?php if ($editData): ?>
        <input type="hidden" name="id_pelanggan" value="<?= (int)$editData['id_pelanggan'] ?>">
      <?php endif; ?>

      <div class="card-body">
        <div class="form-group">
          <label class="form-label">Nama Pelanggan *</label>
          <input type="text" name="nama_pelanggan" class="form-control" value="<?= htmlspecialchars($editData['nama_pelanggan'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Nomor HP / WA *</label>
          <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($editData['no_hp'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Alamat *</label>
          <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($editData['alamat'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="card-footer" style="display:flex; gap:8px;">
        <?php if ($editData): ?>
          <button type="submit" name="update" class="btn btn-primary" style="flex:1;">Update Pelanggan</button>
          <button type="button" onclick="window.location.href='data-pelanggan.php'" class="btn btn-light">Batal</button>
        <?php else: ?>
          <button type="submit" name="simpan" class="btn btn-primary btn-block">Simpan Pelanggan</button>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="card col-span-8">
    <div class="card-header">
      <h2 class="card-title">Daftar Pelanggan Terdaftar</h2>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Nama &amp; Email</th>
              <th>No. HP</th>
              <th>Alamat</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($p = mysqli_fetch_assoc($result)): ?>
              <?php
              $waNumber = formatWaNumber($p['no_hp'] ?? '');
              $waText = rawurlencode(
                "Halo " . ($p['nama_pelanggan'] ?? '') .
                  ", pesanan servis Anda sedang dalam proses pengerjaan. Mohon menunggu informasi selanjutnya. Terima kasih."
              );
              $waUrl    = $waNumber ? "https://wa.me/{$waNumber}?text={$waText}" : null;
              ?>
              <tr>
                <td>
                  <div class="font-bold">
                    <span><?= htmlspecialchars($p['nama_pelanggan']) ?></span>
                    <?php if ($waUrl): ?>
                      <span class="contact-actions">
                        <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-contact btn-wa" title="Chat WhatsApp ke <?= htmlspecialchars($p['nama_pelanggan']) ?>">
                          <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.75 14.08c-.24.68-1.41 1.3-1.93 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.15-.19-1.18-1.57-1.18-3 0-1.43.75-2.13 1.01-2.42.27-.29.59-.36.79-.36.2 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.02 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z" />
                          </svg>
                        </a>
                      </span>
                    <?php endif; ?>
                  </div>
                  <div class="small text-muted"><?= htmlspecialchars($p['email'] ?? '-') ?></div>
                </td>
                <td class="small"><?= htmlspecialchars($p['no_hp']) ?></td>
                <td class="small"><?= htmlspecialchars($p['alamat'] ?? '-') ?></td>
                <td class="text-center">
                  <div class="aksi-group">
                    <button type="button"
                      onclick="window.location.href='data-pelanggan.php?edit=<?= $p['id_pelanggan'] ?>'"
                      class="btn btn-xs btn-light"
                      title="Edit"
                      aria-label="Edit">
                      <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                      </svg>
                    </button>

                    <a href="../proses/proses_pelanggan.php?hapus=<?= $p['id_pelanggan'] ?>"
                      onclick="bukaModal(event, 'Hapus Pelanggan', 'Hapus pelanggan ini?', 'Ya, Hapus', '#dc2626')"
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
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once '../layout/footer.php'; ?>