<?php
require_once '../config/cek_session.php';
require_once '../config/koneksi.php';

$userRole  = $_SESSION['role'] ?? 'admin';
$isAdmin   = ($userRole === 'admin');
$idTeknisi = (int)($_SESSION['id_teknisi'] ?? 0);

$pageTitle = $isAdmin ? "Data Servis & Tiket" : "Tugas Servis Saya";

$q      = mysqli_real_escape_string($conn, $_GET['q'] ?? '');
$status = mysqli_real_escape_string($conn, $_GET['status'] ?? '');

$where = "WHERE 1=1";
if (!$isAdmin) {
    $where .= " AND s.id_teknisi = $idTeknisi";
}
if ($q !== '')      $where .= " AND (s.nomor_servis LIKE '%$q%' OR p.nama_pelanggan LIKE '%$q%' OR s.merek LIKE '%$q%')";
if ($status !== '') $where .= " AND s.status = '$status'";

$sql = "SELECT s.*, p.nama_pelanggan, p.no_hp, t.nama_teknisi,
        (s.biaya_jasa + IFNULL(ds.total_sparepart, 0)) AS total_biaya,
        ds.daftar_sparepart,
        IF(pb.id_pembayaran IS NOT NULL, 'Lunas', 'Belum Lunas') AS status_bayar
        FROM servis s
        JOIN pelanggan p ON s.id_pelanggan = p.id_pelanggan
        LEFT JOIN teknisi t ON s.id_teknisi = t.id_teknisi
        LEFT JOIN (
            SELECT
                ds.id_servis,
                SUM(ds.jumlah * ds.harga_satuan) AS total_sparepart,
                GROUP_CONCAT(CONCAT(IFNULL(sp.nama_sparepart, 'Part'), ' (', ds.jumlah, 'x)') SEPARATOR ', ') AS daftar_sparepart
            FROM detail_servis ds
            LEFT JOIN sparepart sp ON ds.id_sparepart = sp.id_sparepart
            GROUP BY ds.id_servis
        ) ds ON s.id_servis = ds.id_servis
        LEFT JOIN (
            SELECT id_servis, MAX(id_pembayaran) AS id_pembayaran
            FROM pembayaran
            GROUP BY id_servis
        ) pb ON s.id_servis = pb.id_servis
        $where ORDER BY s.id_servis DESC";
$result = mysqli_query($conn, $sql);

require_once '../layout/header.php';
?>
<div class="card">
  <div class="card-header">
    <h2 class="card-title"><svg class="svg-icon"><use href="#ico-ticket"></use></svg><span><?= $isAdmin ? 'Manajemen Data Servis &amp; Tiket' : 'Daftar Tugas Servis Saya' ?></span></h2>
  </div>
  <div class="card-body">
    <form method="GET" class="form-row mb-16">
      <div class="form-col-6"><input type="text" name="q" class="form-control" placeholder="Cari nomor tiket, nama, atau merk..." value="<?= htmlspecialchars($q) ?>"></div>
      <div class="form-col-6" style="display:flex; gap:8px;">
        <select name="status" class="form-control" onchange="this.form.submit()">
          <option value="">-- Semua Status --</option>
          <?php foreach (['Menunggu','Diproses','Selesai','Diambil','Dibatalkan'] as $st): ?>
            <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>
        <button type="button" onclick="window.location.href='data-servis.php'" class="btn btn-light" style="text-decoration:none; cursor:pointer;">Reset</button>
      </div>
    </form>

    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Nomor Servis</th>
            <th>Pelanggan</th>
            <th>Perangkat</th>
            <th>Keluhan &amp; Teknisi</th>
            <th>Status</th>
            <th>Biaya &amp; Bayar</th>
            <?php if ($isAdmin): ?>
              <th class="text-center">Aksi</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($s = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><div class="font-bold"><?= htmlspecialchars($s['nomor_servis']) ?></div><div class="small text-muted"><?= date('d M Y', strtotime($s['tanggal_masuk'])) ?></div></td>
              <td><div class="font-bold"><?= htmlspecialchars($s['nama_pelanggan']) ?></div><div class="small text-muted"><?= htmlspecialchars($s['no_hp']) ?></div></td>
              <td><span class="badge-chip outline"><?= htmlspecialchars($s['jenis_perangkat']) ?></span> <strong><?= htmlspecialchars($s['merek']) ?></strong></td>
              <td>
                <div class="small"><?= htmlspecialchars($s['keluhan']) ?></div>
                <div class="small text-muted">Teknisi: <?= htmlspecialchars($s['nama_teknisi'] ?? '-') ?></div>
                <?php if (!empty($s['daftar_sparepart'])): ?>
                  <div class="small text-muted">Part: <?= htmlspecialchars($s['daftar_sparepart']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <form action="../proses/proses_servis.php" method="POST">
                  <input type="hidden" name="id_servis" value="<?= $s['id_servis'] ?>">
                  <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                    <?php foreach (['Menunggu','Diproses','Selesai','Diambil','Dibatalkan'] as $opt): ?>
                      <option value="<?= $opt ?>" <?= $s['status'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                  </select>
                </form>
              </td>
              <td>
                <div class="font-bold">Rp <?= number_format($s['total_biaya'],0,',','.') ?></div>
                <span class="status-pill <?= $s['status_bayar'] === 'Lunas' ? 'pay-lunas' : 'pay-belum' ?>"><?= $s['status_bayar'] ?></span>
              </td>
              <?php if ($isAdmin): ?>
              <td class="text-center">
                <div class="btn-group" style="display: inline-flex; gap: 4px;">
                  <!-- Tombol Icon Nota -->
                  <a href="laporan-invoice.php?cetak=<?= $s['id_servis'] ?>" class="btn btn-xs btn-outline" title="Cetak Nota">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                      <polyline points="14 2 14 8 20 8"></polyline>
                      <line x1="16" y1="13" x2="8" y2="13"></line>
                      <line x1="16" y1="17" x2="8" y2="17"></line>
                      <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                  </a>

                  <!-- Tombol Icon Sampah (Hapus) -->
                  <a href="../proses/proses_servis.php?hapus=<?= $s['id_servis'] ?>" onclick="bukaModal(event, 'Hapus Tiket', 'Hapus tiket ini?', 'Ya, Hapus', '#dc2626')" class="btn btn-xs btn-danger-soft" title="Hapus">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="3 6 5 6 21 6"></polyline>
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                      <line x1="10" y1="11" x2="10" y2="17"></line>
                      <line x1="14" y1="11" x2="14" y2="17"></line>
                    </svg>
                  </a>
                </div>
              </td>
              <?php endif; ?>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="<?= $isAdmin ? 7 : 6 ?>" class="text-center" style="padding: 20px;">Belum ada tugas servis yang cocok.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once '../layout/footer.php'; ?>