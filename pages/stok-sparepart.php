<?php
require_once '../config/cek_session.php';
require_once '../config/koneksi.php';

$userRole = $_SESSION['role'] ?? 'admin';
$isAdmin  = ($userRole === 'admin');

$pageTitle = "Stok Sparepart & Gudang";
$result = mysqli_query($conn, "SELECT * FROM sparepart ORDER BY id_sparepart DESC");
require_once '../layout/header.php';
?>

<style>
  .stok-control {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .btn-stok {
    width: 24px;
    height: 24px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    font-weight: 700;
    font-size: 14px;
    line-height: 1;
    border: 1px solid #d1d5db;
    background: #fff;
    color: #1f2937;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .btn-stok:hover:not(.disabled) {
    background: #f3f4f6;
    border-color: #9ca3af;
  }
  .btn-stok.disabled {
    opacity: 0.4;
    pointer-events: none;
  }
  .btn-icon-delete {
    width: 30px;
    height: 30px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
  }
</style>

<div class="grid grid-12">
  <?php if ($isAdmin): ?>
  <div class="card col-span-4">
    <div class="card-header"><h2 class="card-title"><svg class="svg-icon"><use href="#ico-chip"></use></svg><span>Tambah Sparepart</span></h2></div>
    <form action="../proses/proses_sparepart.php" method="POST">
      <div class="card-body">
        <div class="form-group"><label class="form-label">Nama Sparepart *</label><input type="text" name="nama_sparepart" class="form-control" required></div>
        <div class="form-group">
          <label class="form-label">Kategori</label>
          <select name="kategori" class="form-control">
            <option value="Storage (SSD/HDD)">Storage (SSD/HDD)</option>
            <option value="Memory (RAM)">Memory (RAM)</option>
            <option value="Baterai & Charger">Baterai &amp; Charger</option>
            <option value="Layar LCD / LED">Layar LCD / LED</option>
            <option value="Keyboard & Touchpad">Keyboard &amp; Touchpad</option>
            <option value="Cooling & Thermal">Cooling &amp; Thermal</option>
            <option value="Processor">Processor</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Harga Jual (Rp) *</label><input type="number" name="harga" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Jumlah Stok *</label><input type="number" name="stok" class="form-control" required></div>
      </div>
      <div class="card-footer"><button type="submit" name="simpan" class="btn btn-primary btn-block">Simpan Sparepart</button></div>
    </form>
  </div>
  <?php endif; ?>

  <div class="card <?= $isAdmin ? 'col-span-8' : 'col-span-12' ?>">
    <div class="card-header">
      <h2 class="card-title">Inventaris Suku Cadang</h2>
      <?php if (!$isAdmin): ?>
        <span class="badge-chip outline">Mode Lihat Saja (Read-Only)</span>
      <?php endif; ?>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Nama Part</th>
              <th>Kategori</th>
              <th>Harga</th>
              <th class="text-center">Stok</th>
              <?php if ($isAdmin): ?>
                <th class="text-center">Aksi</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php while ($p = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><strong><?= htmlspecialchars($p['nama_sparepart']) ?></strong></td>
              <td class="small"><?= htmlspecialchars($p['kategori']) ?></td>
              <td class="font-bold">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
              <td class="text-center">
                <?php if ($isAdmin): ?>
                  <div class="stok-control">
                    <a href="../proses/proses_sparepart.php?kurang=<?= $p['id_sparepart'] ?>"
                       class="btn-stok <?= $p['stok'] <= 0 ? 'disabled' : '' ?>"
                       title="Kurangi stok">−</a>
                    <span class="status-pill <?= $p['stok'] <= 2 ? 'st-sparepart' : 'st-selesai' ?>">
                      <?= $p['stok'] ?> Unit
                    </span>
                    <a href="../proses/proses_sparepart.php?tambah=<?= $p['id_sparepart'] ?>"
                       class="btn-stok"
                       title="Tambah stok">+</a>
                  </div>
                <?php else: ?>
                  <span class="status-pill <?= $p['stok'] <= 2 ? 'st-sparepart' : 'st-selesai' ?>">
                    <?= $p['stok'] ?> Unit
                  </span>
                <?php endif; ?>
              </td>
              <?php if ($isAdmin): ?>
              <td class="text-center">
                <a href="../proses/proses_sparepart.php?hapus=<?= $p['id_sparepart'] ?>"
                   onclick="bukaModal(event, 'Hapus Sparepart', 'Hapus sparepart ini?', 'Ya, Hapus', '#dc2626')"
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
              <?php endif; ?>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once '../layout/footer.php'; ?>