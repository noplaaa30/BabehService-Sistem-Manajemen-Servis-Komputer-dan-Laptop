</main>
    <footer class="main-footer no-print">
      <div><strong>BabehServis</strong> &mdash; Sistem Informasi Manajemen Servis Komputer &amp; Laptop.</div>
      <div>Arsitektur Hybrid PHP &amp; PBO</div>
    </footer>
  </div>
</div>

</div>
    </div>
  </div>
</div>

<style>
  .star-red {
    color: #dc2626;
    font-weight: bold;
  }
</style>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("label").forEach(function (label) {
      if (label.innerHTML.includes("*")) {
        label.innerHTML = label.innerHTML.replace(/\*/g, '<span class="star-red">*</span>');
      }
    });
  });
</script>

<script src="<?= $rootUrl ?? '' ?>js/script.js" defer></script>

<style>
  .custom-modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(2px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
  }
  .custom-modal-overlay.show {
    display: flex;
  }
  .custom-modal-box {
    background: #fff;
    width: 100%;
    max-width: 360px;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15);
    text-align: center;
    animation: modalPop 0.18s ease-out;
  }
  @keyframes modalPop {
    from { transform: scale(0.92); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
  }
  .custom-modal-title {
    font-size: 16px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 6px;
  }
  .custom-modal-text {
    font-size: 14px;
    color: #4b5563;
    margin-bottom: 18px;
  }
  .custom-modal-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
  }
  .custom-modal-actions button,
  .custom-modal-actions a {
    flex: 1;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    border: 1px solid transparent;
  }
  .btn-modal-cancel {
    background: #f3f4f6;
    color: #374151;
    border-color: #d1d5db;
  }
  .btn-modal-confirm {
    background: #dc2626;
    color: #fff;
  }
</style>

<div id="customConfirmModal" class="custom-modal-overlay">
  <div class="custom-modal-box">
    <div id="confirmTitle" class="custom-modal-title">Konfirmasi</div>
    <div id="confirmText" class="custom-modal-text">Apakah Anda yakin?</div>
    <div class="custom-modal-actions">
      <button type="button" class="btn-modal-cancel" onclick="tutupModal()">Batal</button>
      <a href="#" id="confirmYesBtn" class="btn-modal-confirm">Ya, Lanjutkan</a>
    </div>
  </div>
</div>

<script>
function bukaModal(event, judul, pesan, teksYa = 'Ya, Lanjutkan', warnaYa = '#dc2626') {
  event.preventDefault();
  document.getElementById('confirmTitle').textContent = judul;
  document.getElementById('confirmText').textContent = pesan;
  const yesBtn = document.getElementById('confirmYesBtn');
  yesBtn.textContent = teksYa;
  yesBtn.style.background = warnaYa;
  yesBtn.href = event.currentTarget.getAttribute('href');
  document.getElementById('customConfirmModal').classList.add('show');
}
function tutupModal() {
  document.getElementById('customConfirmModal').classList.remove('show');
}
</script>

</body>
</html>