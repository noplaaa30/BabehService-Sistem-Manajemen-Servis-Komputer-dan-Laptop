<?php

require_once '../config/cek_session.php';
if (isset($_SESSION['role']) && $_SESSION['role'] === 'teknisi') {
  header("Location: data-servis.php");
  exit;
}

$pageTitle = "Input Servis Baru";
require_once '../config/koneksi.php';

$qPelanggan = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");
$qTeknisi   = mysqli_query($conn, "
  SELECT t.id_teknisi, t.nama_teknisi, t.keahlian,
         COUNT(s.id_servis) AS beban_aktif
  FROM teknisi t
  LEFT JOIN servis s 
    ON t.id_teknisi = s.id_teknisi 
    AND s.status IN ('Menunggu', 'Diproses')
  WHERE t.status = 'aktif'
  GROUP BY t.id_teknisi
  ORDER BY beban_aktif ASC, t.nama_teknisi ASC
");
$qSparepart = mysqli_query($conn, "SELECT * FROM sparepart WHERE stok > 0");

require_once '../layout/header.php';
?>
<div class="card">
  <div class="card-header">
    <h2 class="card-title"><svg class="svg-icon">
        <use href="#ico-plus"></use>
      </svg><span>Form Penerimaan Servis Baru</span></h2>
  </div>
  <form action="../proses/proses_servis.php" method="POST">
    <div class="card-body">
      <div class="section-divider"><svg class="svg-icon-sm">
          <use href="#ico-users"></use>
        </svg><span>1. Informasi Pelanggan</span></div>
      <div class="form-row">
        <div class="form-col-4">
          <div class="form-group">
            <label class="form-label">Pilih Pelanggan Lama (Opsional)</label>
            <select name="id_pelanggan" class="form-control" onchange="autofillPelanggan(this)">
              <option value="">-- Pelanggan Baru / Ketik Manual --</option>
              <?php while ($p = mysqli_fetch_assoc($qPelanggan)): ?>
                <option value="<?= $p['id_pelanggan'] ?>"
                  data-nama="<?= htmlspecialchars($p['nama_pelanggan']) ?>"
                  data-hp="<?= htmlspecialchars($p['no_hp']) ?>"
                  data-alamat="<?= htmlspecialchars($p['alamat'] ?? '') ?>">
                  <?= htmlspecialchars($p['nama_pelanggan']) ?> (<?= htmlspecialchars($p['no_hp']) ?>)
                </option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>
        <div class="form-col-4">
          <div class="form-group"><label class="form-label">Nama Lengkap Pelanggan *</label><input type="text" id="servis-nama-pelanggan" name="nama_pelanggan" class="form-control" required></div>
        </div>
        <div class="form-col-4">
          <div class="form-group"><label class="form-label">Nomor HP / WhatsApp *</label><input type="text" id="servis-hp-pelanggan" name="no_hp" class="form-control" required></div>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Alamat Pelanggan *</label>
        <textarea id="servis-alamat-pelanggan" name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat lengkap pelanggan" required></textarea>
      </div>

      <div class="section-divider"><svg class="svg-icon-sm">
          <use href="#ico-laptop"></use>
        </svg><span>2. Detail Perangkat &amp; Keluhan</span></div>
      <div class="form-row">
        <div class="form-col-6">
          <div class="form-group">
            <label class="form-label">Jenis Perangkat *</label>
            <select name="jenis_perangkat" class="form-control" required>
              <option value="Laptop">Laptop / Notebook</option>
              <option value="PC Desktop">PC Desktop / Rakitan</option>
              <option value="All-in-One (AIO)">All-in-One (AIO)</option>
              <option value="MacBook / iMac">MacBook / iMac</option>
            </select>
          </div>
        </div>
        <div class="form-col-6">
          <div class="form-group"><label class="form-label">Merek &amp; Tipe / Model *</label><input type="text" name="merek" class="form-control" required></div>
        </div>
      </div>
      <div class="form-group"><label class="form-label">Keluhan Kerusakan *</label><textarea name="keluhan" class="form-control" rows="3" required></textarea></div>

      <div class="section-divider"><svg class="svg-icon-sm">
          <use href="#ico-ticket"></use>
        </svg><span>3. Penugasan Teknisi &amp; Biaya</span></div>
      <div class="form-row">
        <div class="form-col-4">
          <div class="form-group">
            <label class="form-label">Teknisi Penanggung Jawab</label>
            <select name="id_teknisi" class="form-control">
              <option value="">-- Otomatis (Rekomendasi Sistem / Greedy) --</option>
              <?php while ($t = mysqli_fetch_assoc($qTeknisi)):
                $beban = (int)$t['beban_aktif'];
                $labelPenuh = $beban >= 5 ? ' — Penuh!' : '';
              ?>
                <option value="<?= $t['id_teknisi'] ?>">
                  <?= htmlspecialchars($t['nama_teknisi']) ?> - <?= htmlspecialchars($t['keahlian']) ?> (<?= $beban ?> antrean<?= $labelPenuh ?>)
                </option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>
        <div class="form-col-4">
          <div class="form-group">
            <label class="form-label">Gunakan Sparepart (Opsional)</label>
            <div id="wadah-sparepart">
              <div class="baris-sparepart" style="display:flex; gap:6px; margin-bottom:6px; align-items:center;">
                <select name="id_sparepart[]" class="form-control" style="flex:1; min-width:0;" onchange="hitungTotalSparepart()">
                  <option value="" data-harga="0">-- Tanpa Penggantian Part / Jasa Saja --</option>
                  <?php while ($sp = mysqli_fetch_assoc($qSparepart)): ?>
                    <option value="<?= $sp['id_sparepart'] ?>" data-harga="<?= $sp['harga'] ?>">
                      <?= htmlspecialchars($sp['nama_sparepart']) ?> (Stok: <?= $sp['stok'] ?> | Rp <?= number_format($sp['harga'], 0, ',', '.') ?>)
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>
            <button type="button" onclick="tambahSparepart()" class="btn btn-sm btn-outline" style="margin-top:4px;">+ Tambah Sparepart</button>
          </div>
        </div>
        <div class="form-col-4">
          <div class="form-group"><label class="form-label">Estimasi / Total Biaya (Rp) *</label><input type="number" id="servis-biaya" name="total_biaya" class="form-control" value="150000" required></div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-col-4">
          <div class="form-group">
            <label class="form-label">Status Pengerjaan</label>
            <select name="status" class="form-control">
              <option value="Menunggu">Menunggu</option>
              <option value="Diproses">Diproses</option>
              <option value="Selesai">Selesai</option>
            </select>
          </div>
        </div>
        <div class="form-col-4">
          <div class="form-group">
            <label class="form-label">Status Pembayaran</label>
            <select name="pembayaran" class="form-control">
              <option value="Belum Lunas">Belum Lunas</option>
              <option value="Lunas">Lunas</option>
            </select>
          </div>
        </div>
        <div class="form-col-4">
          <div class="form-group"><label class="form-label">Catatan / Tindakan</label><input type="text" name="tindakan" class="form-control"></div>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <button type="button" onclick="window.location.href='data-servis.php'" class="btn btn-light">Batal</button>
      <button type="submit" name="simpan_servis" class="btn btn-primary">Simpan Data Servis</button>
    </div>
  </form>
</div>

<script>
  function autofillPelanggan(selectEl) {
    const opt = selectEl.options[selectEl.selectedIndex];
    const namaInput = document.getElementById('servis-nama-pelanggan');
    const hpInput = document.getElementById('servis-hp-pelanggan');
    const alamatInput = document.getElementById('servis-alamat-pelanggan');

    if (selectEl.value !== '') {
      namaInput.value = opt.getAttribute('data-nama') || '';
      hpInput.value = opt.getAttribute('data-hp') || '';
      alamatInput.value = opt.getAttribute('data-alamat') || '';
    } else {
      namaInput.value = '';
      hpInput.value = '';
      alamatInput.value = '';
    }
  }

  function tambahSparepart() {
    const wadah = document.getElementById('wadah-sparepart');
    const klon = wadah.querySelector('.baris-sparepart').cloneNode(true);

    klon.querySelector('select').value = '';

    const btnHapus = document.createElement('button');
    btnHapus.type = 'button';
    btnHapus.className = 'btn btn-sm btn-outline';
    btnHapus.style.cssText = 'flex-shrink:0; color:#b91c1c; border-color:#fca5a5;';
    btnHapus.textContent = '×';
    btnHapus.title = 'Hapus sparepart';
    btnHapus.onclick = function() {
      klon.remove();
      hitungTotalSparepart();
    };
    klon.appendChild(btnHapus);

    wadah.appendChild(klon);
  }

  function hitungTotalSparepart() {
    const semuaSelect = document.querySelectorAll('#wadah-sparepart select[name="id_sparepart[]"]');
    let totalPart = 0;
    let adaPart = false;

    semuaSelect.forEach(function(sel) {
      const opt = sel.options[sel.selectedIndex];
      const harga = opt ? (parseFloat(opt.getAttribute('data-harga')) || 0) : 0;
      if (sel.value !== '') {
        adaPart = true;
        totalPart += harga;
      }
    });

    // Jasa default: 100.000 jika ganti part, 150.000 jika jasa saja
    const biayaJasa = adaPart ? 100000 : 150000;
    document.getElementById('servis-biaya').value = totalPart + biayaJasa;
  }
</script>

<?php require_once '../layout/footer.php'; ?>