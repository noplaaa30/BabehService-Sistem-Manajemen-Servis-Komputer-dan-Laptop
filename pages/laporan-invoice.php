<?php

require_once '../config/cek_session.php';
if (isset($_SESSION['role']) && $_SESSION['role'] === 'teknisi') {
  header("Location: data-servis.php");
  exit;
}

$pageTitle = "Laporan & Invoice";
require_once '../config/koneksi.php';

$sql = "SELECT s.*, p.nama_pelanggan, p.no_hp,
        (s.biaya_jasa + IFNULL(ds.total_sparepart, 0)) AS total_biaya,
        ds.daftar_sparepart,
        IF(pb.id_pembayaran IS NOT NULL, 'Lunas', 'Belum Lunas') AS status_bayar
        FROM servis s
        JOIN pelanggan p ON s.id_pelanggan = p.id_pelanggan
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
        ORDER BY s.id_servis DESC";
$result = mysqli_query($conn, $sql);

$semuaServis = [];
$totalLunas  = 0;
$totalBelum  = 0;
while ($r = mysqli_fetch_assoc($result)) {
  $semuaServis[] = $r;
  if ($r['status_bayar'] === 'Lunas') {
    $totalLunas += (float)$r['total_biaya'];
  } else {
    $totalBelum += (float)$r['total_biaya'];
  }
}

$cetakItem   = null;
$detailParts = [];
if (!empty($_GET['cetak'])) {
  $idCetak = (int)$_GET['cetak'];
  foreach ($semuaServis as $item) {
    if ((int)$item['id_servis'] === $idCetak) {
      $cetakItem = $item;
      break;
    }
  }

  // Ambil semua baris sparepart untuk nota yang sedang di-preview/cetak
  if ($cetakItem) {
    $qParts = mysqli_query(
      $conn,
      "SELECT ds.jumlah, ds.harga_satuan, IFNULL(sp.nama_sparepart, 'Sparepart') AS nama_sparepart
       FROM detail_servis ds
       LEFT JOIN sparepart sp ON ds.id_sparepart = sp.id_sparepart
       WHERE ds.id_servis = $idCetak"
    );
    while ($pt = mysqli_fetch_assoc($qParts)) {
      $detailParts[] = $pt;
    }
  }
}

require_once '../layout/header.php';
?>

<style>
  /* Styling Nota Profesional */
  .nota-wrapper {
    max-width: 780px;
    margin: 0 auto;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 32px;
    color: #1e293b;
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
  }
  .nota-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    padding-bottom: 20px;
    border-bottom: 2px solid #0f172a;
    margin-bottom: 22px;
  }
  .nota-brand h2 {
    margin: 0 0 4px 0;
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.3px;
  }
  .nota-brand p {
    margin: 2px 0;
    font-size: 12.5px;
    color: #475569;
    line-height: 1.4;
  }
  .nota-meta {
    text-align: right;
  }
  .nota-title {
    font-size: 18px;
    font-weight: 800;
    letter-spacing: 1px;
    color: #2563eb;
    margin: 0 0 6px 0;
  }
  .nota-meta p {
    margin: 2px 0;
    font-size: 13px;
    color: #334155;
  }
  .nota-badge {
    display: inline-block;
    margin-top: 8px;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.6px;
    text-transform: uppercase;
  }
  .nota-badge.lunas {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #86efac;
  }
  .nota-badge.belum {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
  }
  .nota-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 22px;
  }
  .nota-info-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px 14px;
  }
  .nota-info-box h5 {
    margin: 0 0 8px 0;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748b;
  }
  .nota-info-box p {
    margin: 3px 0;
    font-size: 13px;
    line-height: 1.45;
  }
  .nota-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 18px;
  }
  .nota-table thead th {
    background: #0f172a;
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 10px 12px;
    text-align: left;
  }
  .nota-table tbody td {
    padding: 10px 12px;
    font-size: 13px;
    border-bottom: 1px solid #e2e8f0;
    vertical-align: top;
  }
  .nota-table tbody tr:nth-child(even) {
    background: #f8fafc;
  }
  .nota-table .num {
    text-align: right;
    white-space: nowrap;
  }
  .nota-table .center {
    text-align: center;
  }
  .nota-summary-wrap {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 20px;
    margin-top: 12px;
  }
  .nota-notes {
    flex: 1;
    font-size: 11.5px;
    color: #475569;
    background: #f8fafc;
    border-left: 3px solid #2563eb;
    padding: 10px 12px;
    border-radius: 0 6px 6px 0;
  }
  .nota-notes strong {
    display: block;
    color: #0f172a;
    margin-bottom: 4px;
    font-size: 12px;
  }
  .nota-notes ul {
    margin: 0;
    padding-left: 16px;
  }
  .nota-totals {
    width: 270px;
    flex-shrink: 0;
  }
  .nota-totals-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 4px;
    font-size: 13px;
    color: #334155;
    border-bottom: 1px dashed #cbd5e1;
  }
  .nota-totals-row.grand-total {
    margin-top: 6px;
    padding: 10px 12px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 6px;
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    border-bottom: 1px solid #bfdbfe;
  }
  .nota-signatures {
    display: flex;
    justify-content: space-between;
    margin-top: 36px;
    text-align: center;
    font-size: 13px;
  }
  .nota-sig-col {
    width: 190px;
  }
  .nota-sig-space {
    height: 60px;
  }
  .nota-sig-line {
    border-top: 1px solid #334155;
    padding-top: 6px;
    font-weight: 600;
  }
  .nota-footer-thanks {
    text-align: center;
    margin-top: 24px;
    padding-top: 12px;
    border-top: 1px solid #e2e8f0;
    font-size: 12px;
    color: #64748b;
  }

  /* Aturan saat dicetak (Print) */
  @media print {
    body {
      background: #ffffff !important;
      margin: 0 !important;
      padding: 0 !important;
    }
    .no-print {
      display: none !important;
    }
    .card, .card-body {
      border: none !important;
      box-shadow: none !important;
      padding: 0 !important;
      margin: 0 !important;
    }
    .nota-wrapper {
      max-width: 100%;
      border: none;
      box-shadow: none;
      padding: 0;
    }
  }
</style>

<div class="grid grid-3 mb-16 no-print">
  <div class="info-box featured">
    <div class="info-box-icon"><svg class="svg-icon-lg">
        <use href="#ico-check"></use>
      </svg></div>
    <div>
      <div class="small" style="color:#d1d5db;">Total Pendapatan Lunas</div>
      <div class="font-bold" style="font-size:17px;">Rp <?= number_format($totalLunas, 0, ',', '.') ?></div>
    </div>
  </div>
  <div class="info-box">
    <div class="info-box-icon"><svg class="svg-icon-lg">
        <use href="#ico-inbox"></use>
      </svg></div>
    <div>
      <div class="small text-muted">Piutang / Belum Lunas</div>
      <div class="font-bold" style="font-size:17px;">Rp <?= number_format($totalBelum, 0, ',', '.') ?></div>
    </div>
  </div>
  <div class="info-box">
    <div class="info-box-icon"><svg class="svg-icon-lg">
        <use href="#ico-invoice"></use>
      </svg></div>
    <div>
      <div class="small text-muted">Total Estimasi Transaksi</div>
      <div class="font-bold" style="font-size:17px;">Rp <?= number_format($totalLunas + $totalBelum, 0, ',', '.') ?></div>
    </div>
  </div>
</div>

<?php if ($cetakItem): ?>
  <?php
    $isLunas = ($cetakItem['status_bayar'] === 'Lunas');
    $subtotalSparepart = 0;
    foreach ($detailParts as $pt) {
      $subtotalSparepart += ((int)$pt['jumlah'] * (float)$pt['harga_satuan']);
    }
  ?>
  <div class="card mb-16">
    <div class="card-header no-print">
      <h2 class="card-title">Preview Nota: <?= htmlspecialchars($cetakItem['nomor_servis']) ?></h2>
      <div class="btn-group">
        <?php if (!$isLunas): ?>
          <button type="button" onclick="window.location.href='../proses/proses_servis.php?lunas=<?= $cetakItem['id_servis'] ?>&jml=<?= $cetakItem['total_biaya'] ?>'" class="btn btn-sm btn-outline" style="text-decoration:none; cursor:pointer;">Tandai Lunas</button>
        <?php endif; ?>
        <button type="button" class="btn btn-sm btn-primary" onclick="window.print()" style="cursor:pointer;">Cetak Nota</button>
        <button type="button" onclick="window.location.href='laporan-invoice.php'" class="btn btn-sm btn-light" style="text-decoration:none; cursor:pointer;">Tutup</button>
      </div>
    </div>
    <div class="card-body">
      <div class="nota-wrapper" id="printable-invoice-area">
        <!-- Header Nota -->
        <div class="nota-header">
          <div class="nota-brand">
            <h2>Babeh Service</h2>
            <p>Spesialis Servis Laptop, PC &amp; Perbaikan Hardware</p>
            <p>Jl. Sukaluyu Desa Kalikapa • Telp/WA: 085745803593</p>
          </div>
          <div class="nota-meta">
            <div class="nota-title">NOTA SERVIS</div>
            <p><strong>No. Tiket:</strong> <?= htmlspecialchars($cetakItem['nomor_servis']) ?></p>
            <p><strong>Tanggal:</strong> <?= date('d M Y', strtotime($cetakItem['tanggal_masuk'])) ?></p>
            <span class="nota-badge <?= $isLunas ? 'lunas' : 'belum' ?>">
              <?= htmlspecialchars($cetakItem['status_bayar']) ?>
            </span>
          </div>
        </div>

        <!-- Informasi Pelanggan & Perangkat -->
        <div class="nota-info-grid">
          <div class="nota-info-box">
            <h5>Data Pelanggan</h5>
            <p><strong><?= htmlspecialchars($cetakItem['nama_pelanggan']) ?></strong></p>
            <p>No. HP / WA: <?= htmlspecialchars($cetakItem['no_hp']) ?></p>
          </div>
          <div class="nota-info-box">
            <h5>Detail Perangkat</h5>
            <p><strong><?= htmlspecialchars($cetakItem['jenis_perangkat'] . ' - ' . $cetakItem['merek']) ?></strong></p>
            <p>Keluhan: <?= htmlspecialchars($cetakItem['keluhan']) ?></p>
          </div>
        </div>

        <!-- Tabel Rincian Biaya -->
        <table class="nota-table">
          <thead>
            <tr>
              <th class="center" style="width:42px;">No</th>
              <th>Deskripsi Item / Jasa</th>
              <th class="center" style="width:65px;">Qty</th>
              <th class="num" style="width:130px;">Harga Satuan</th>
              <th class="num" style="width:135px;">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; ?>
            <?php foreach ($detailParts as $part): ?>
              <?php
                $qty      = (int)$part['jumlah'];
                $harga    = (float)$part['harga_satuan'];
                $subtotal = $qty * $harga;
              ?>
              <tr>
                <td class="center"><?= $no++ ?></td>
                <td><strong>Sparepart:</strong> <?= htmlspecialchars($part['nama_sparepart']) ?></td>
                <td class="center"><?= $qty ?></td>
                <td class="num">Rp <?= number_format($harga, 0, ',', '.') ?></td>
                <td class="num">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
              </tr>
            <?php endforeach; ?>
            <tr>
              <td class="center"><?= $no++ ?></td>
              <td><strong>Jasa Servis &amp; Pengecekan</strong></td>
              <td class="center">1</td>
              <td class="num">Rp <?= number_format((float)$cetakItem['biaya_jasa'], 0, ',', '.') ?></td>
              <td class="num">Rp <?= number_format((float)$cetakItem['biaya_jasa'], 0, ',', '.') ?></td>
            </tr>
          </tbody>
        </table>

        <!-- Catatan & Ringkasan Total -->
        <div class="nota-summary-wrap">
          <div class="nota-notes">
            <strong>Syarat &amp; Ketentuan Garansi:</strong>
            <ul>
              <li>Nota ini wajib dibawa saat pengambilan atau klaim garansi.</li>
              <li>Garansi servis berlaku 30 hari untuk kerusakan yang sama.</li>
              <li>Kerusakan akibat cairan, jatuh, atau segel rusak tidak termasuk garansi.</li>
            </ul>
          </div>
          <div class="nota-totals">
            <div class="nota-totals-row">
              <span>Subtotal Sparepart</span>
              <span>Rp <?= number_format($subtotalSparepart, 0, ',', '.') ?></span>
            </div>
            <div class="nota-totals-row">
              <span>Biaya Jasa Servis</span>
              <span>Rp <?= number_format((float)$cetakItem['biaya_jasa'], 0, ',', '.') ?></span>
            </div>
            <div class="nota-totals-row grand-total">
              <span>Total</span>
              <span>Rp <?= number_format((float)$cetakItem['total_biaya'], 0, ',', '.') ?></span>
            </div>
          </div>
        </div>

        <!-- Kolom Tanda Tangan -->
        <div class="nota-signatures">
          <div class="nota-sig-col">
            <div>Pelanggan,</div>
            <div class="nota-sig-space"></div>
            <div class="nota-sig-line"><?= htmlspecialchars($cetakItem['nama_pelanggan']) ?></div>
          </div>
          <div class="nota-sig-col">
            <div>Hormat Kami,</div>
            <div class="nota-sig-space"></div>
            <div class="nota-sig-line">Babeh Service</div>
          </div>
        </div>

        <div class="nota-footer-thanks">
          Terima kasih telah mempercayakan perbaikan perangkat Anda kepada Babeh Service Workshop.
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<div class="card no-print">
  <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
    <h2 class="card-title">Rekapitulasi Transaksi &amp; Invoice</h2>
    <button type="button" onclick="window.location.href='export_csv.php'" class="btn btn-sm btn-outline" style="text-decoration:none; cursor:pointer;">Export CSV</button>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Nomor Servis</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Perangkat</th>
            <th>Pembayaran</th>
            <th>Total Biaya</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($semuaServis as $s): ?>
            <tr>
              <td class="font-bold"><?= htmlspecialchars($s['nomor_servis']) ?></td>
              <td class="small"><?= date('d M Y', strtotime($s['tanggal_masuk'])) ?></td>
              <td><?= htmlspecialchars($s['nama_pelanggan']) ?></td>
              <td>
                <?= htmlspecialchars($s['jenis_perangkat'] . ' - ' . $s['merek']) ?>
                <?php if (!empty($s['daftar_sparepart'])): ?>
                  <div class="small text-muted">Part: <?= htmlspecialchars($s['daftar_sparepart']) ?></div>
                <?php endif; ?>
              </td>
              <td><span class="status-pill <?= $s['status_bayar'] === 'Lunas' ? 'pay-lunas' : 'pay-belum' ?>"><?= $s['status_bayar'] ?></span></td>
              <td class="font-bold">Rp <?= number_format($s['total_biaya'], 0, ',', '.') ?></td>
              <td class="text-center"><button type="button" onclick="window.location.href='laporan-invoice.php?cetak=<?= $s['id_servis'] ?>'" class="btn btn-xs btn-primary" style="text-decoration:none; cursor:pointer;">Preview &amp; Print</button></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once '../layout/footer.php'; ?>