<?php
$pageTitle = "Dashboard";
require_once 'config/cek_session.php';
require_once 'config/koneksi.php';

$userRole   = $_SESSION['role'] ?? 'admin';
$isAdmin    = ($userRole === 'admin');
$idTeknisi  = (int)($_SESSION['id_teknisi'] ?? 0);

// Filter query khusus teknisi
$filterWhere = $isAdmin ? "" : "AND id_teknisi = $idTeknisi";
$filterJoin  = $isAdmin ? "" : "WHERE s.id_teknisi = $idTeknisi";

$qAntrian = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM servis WHERE status = 'Menunggu' $filterWhere"))['total'];
$qProses  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM servis WHERE status = 'Diproses' $filterWhere"))['total'];
$qSelesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM servis WHERE status = 'Selesai' $filterWhere"))['total'];

$qOmzet = 0;
if ($isAdmin) {
    $qOmzet = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(jumlah_bayar), 0) AS total FROM pembayaran"))['total'];
}

$qTerbaru = mysqli_query($conn, "SELECT s.*, p.nama_pelanggan, t.nama_teknisi 
    FROM servis s 
    JOIN pelanggan p ON s.id_pelanggan = p.id_pelanggan 
    LEFT JOIN teknisi t ON s.id_teknisi = t.id_teknisi 
    $filterJoin
    ORDER BY s.id_servis DESC LIMIT 5");

require_once 'layout/header.php';
?>

<div class="grid <?= $isAdmin ? 'grid-4' : 'grid-3' ?> mb-16">
  <div class="stat-card tone-soft">
    <div class="stat-card-body">
      <div><h3 class="stat-value"><?= $qAntrian ?></h3><p class="stat-label"><?= $isAdmin ? 'Antrian Masuk' : 'Tugas Menunggu' ?></p></div>
      <div class="stat-icon-box"><svg class="svg-icon-lg"><use href="#ico-inbox"></use></svg></div>
    </div>
    <a class="stat-card-footer" href="pages/data-servis.php?status=Menunggu"><span>Lihat Antrian</span></a>
  </div>

  <div class="stat-card">
    <div class="stat-card-body">
      <div><h3 class="stat-value"><?= $qProses ?></h3><p class="stat-label">Sedang Diproses</p></div>
      <div class="stat-icon-box"><svg class="svg-icon-lg"><use href="#ico-gear"></use></svg></div>
    </div>
    <a class="stat-card-footer" href="pages/data-servis.php?status=Diproses"><span>Pantau Pengerjaan</span></a>
  </div>

  <div class="stat-card tone-soft">
    <div class="stat-card-body">
      <div><h3 class="stat-value"><?= $qSelesai ?></h3><p class="stat-label">Selesai / Siap Ambil</p></div>
      <div class="stat-icon-box"><svg class="svg-icon-lg"><use href="#ico-check"></use></svg></div>
    </div>
    <a class="stat-card-footer" href="pages/data-servis.php?status=Selesai"><span>Lihat Selesai</span></a>
  </div>

  <?php if ($isAdmin): ?>
  <div class="stat-card tone-dark">
    <div class="stat-card-body">
      <div><h3 class="stat-value money">Rp <?= number_format($qOmzet, 0, ',', '.') ?></h3><p class="stat-label">Total Pendapatan (Lunas)</p></div>
      <div class="stat-icon-box"><svg class="svg-icon-lg"><use href="#ico-wallet"></use></svg></div>
    </div>
    <a class="stat-card-footer" href="pages/laporan-invoice.php"><span>Laporan Keuangan</span></a>
  </div>
  <?php endif; ?>
</div>

<div class="card">
  <div class="card-header">
    <h2 class="card-title"><svg class="svg-icon"><use href="#ico-ticket"></use></svg><span><?= $isAdmin ? 'Tiket Servis Terbaru' : 'Tugas Servis Terbaru Saya' ?></span></h2>
    <?php if ($isAdmin): ?>
      <button type="button" onclick="window.location.href='pages/tambah-servis.php'" class="btn btn-sm btn-primary" style="text-decoration:none; cursor:pointer;"><svg class="svg-icon-sm"><use href="#ico-plus"></use></svg><span>Servis Baru</span></button>
    <?php else: ?>
      <a href="pages/data-servis.php" class="btn btn-sm btn-outline">Lihat Semua Tugas</a>
    <?php endif; ?>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Nomor Servis</th>
            <th>Pelanggan</th>
            <th>Perangkat</th>
            <th>Keluhan</th>
            <?php if ($isAdmin): ?>
              <th>Teknisi</th>
            <?php endif; ?>
            <th>Status</th>
            <th>Biaya Jasa</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($qTerbaru) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($qTerbaru)): ?>
            <tr>
              <td><strong><?= htmlspecialchars($row['nomor_servis']) ?></strong></td>
              <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
              <td><span class="badge-chip outline"><?= htmlspecialchars($row['jenis_perangkat']) ?></span> <strong><?= htmlspecialchars($row['merek']) ?></strong></td>
              <td class="small"><?= htmlspecialchars($row['keluhan']) ?></td>
              <?php if ($isAdmin): ?>
                <td class="small"><?= htmlspecialchars($row['nama_teknisi'] ?? 'Belum Ditugaskan') ?></td>
              <?php endif; ?>
              <td><span class="status-pill st-menunggu"><?= htmlspecialchars($row['status']) ?></span></td>
              <td class="font-bold">Rp <?= number_format($row['biaya_jasa'], 0, ',', '.') ?></td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="<?= $isAdmin ? 7 : 6 ?>" class="text-center" style="padding: 20px;">Belum ada tugas servis untuk Anda.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once 'layout/footer.php'; ?>