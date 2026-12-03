<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="card mb-3"><div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-2"><span class="fw-semibold"><i class="bi bi-camera"></i> Kamera Pemindai</span>
        <div class="d-flex gap-2"><button id="btnStart" class="btn btn-sm btn-primary">Nyalakan Kamera</button><button id="btnStop" class="btn btn-sm btn-light border d-none">Matikan</button></div></div>
      <div id="reader"></div>
      <form id="manualForm" class="input-group mt-3"><input id="manualToken" class="form-control font-monospace" placeholder="Atau tempel / ketik token QR (40 karakter)" autocomplete="off"><button class="btn btn-secondary-tk">Validasi</button></form>
      <div class="form-text">Gunakan HTTPS atau localhost agar browser mengizinkan akses kamera. Pemindai barcode USB juga bisa diarahkan ke kolom di atas.</div>
    </div></div>
    <div id="result" class="scan-result mb-3"></div>
  </div>
  <div class="col-lg-5">
    <div class="card mb-3"><div class="card-body">
      <h6 class="fw-bold mb-1"><?= esc($event['event_name']) ?></h6>
      <div class="small text-secondary mb-3"><?= tgl_indo($event['event_date'], true) ?> · <?= esc($event['venue']) ?></div>
      <div class="row text-center g-2">
        <div class="col-4"><div class="bg-light rounded p-2"><div class="small text-secondary">Tiket</div><div class="fs-4 fw-bold" id="sIssued"><?= $summary['issued'] ?></div></div></div>
        <div class="col-4"><div class="bg-success-subtle rounded p-2"><div class="small text-secondary">Hadir</div><div class="fs-4 fw-bold text-success" id="sUsed"><?= $summary['used'] ?></div></div></div>
        <div class="col-4"><div class="bg-warning-subtle rounded p-2"><div class="small text-secondary">Belum</div><div class="fs-4 fw-bold" id="sRemain"><?= $summary['remaining'] ?></div></div></div>
      </div>
      <div class="progress mt-3" style="height:8px"><div class="progress-bar bg-success" id="sBar" style="width:<?= $summary['pct'] ?>%"></div></div>
    </div></div>
    <div class="card"><div class="card-header d-flex justify-content-between"><span>Riwayat Check-in</span><a class="small" href="<?= base_url('admin/checkin/' . $event['id'] . '/attendance') ?>">Rekap lengkap</a></div>
      <ul class="list-group list-group-flush" id="history">
        <?php foreach ($history as $h): ?><li class="list-group-item small d-flex justify-content-between"><span><?= status_badge($h['status']) ?> <?= esc($h['attendee_name'] ?? '(tidak dikenal)') ?> <span class="text-secondary"><?= esc($h['message']) ?></span></span><span class="text-secondary"><?= date('H:i:s', strtotime($h['checkin_time'])) ?></span></li><?php endforeach ?>
      </ul></div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/html5-qrcode.min.js') ?>"></script>
<script>
(() => {
  const url = <?= json_encode(base_url('admin/checkin/' . $event['id'] . '/validate')) ?>;
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  const resultEl = document.getElementById('result');
  let busy = false, last = '', lastAt = 0, scanner = null;
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const beep = ok => { try { const a = new AudioContext(), o = a.createOscillator(); o.frequency.value = ok ? 880 : 220; o.connect(a.destination); o.start(); setTimeout(() => { o.stop(); a.close(); }, ok ? 150 : 450); } catch (e) {} };

  async function validate(token) {
    token = token.trim();
    if (!token || busy || (token === last && Date.now() - lastAt < 3000)) return;
    busy = true; last = token; lastAt = Date.now();
    try {
      const r = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify({ token }) });
      const d = await r.json();
      const t = d.ticket;
      resultEl.className = 'scan-result ' + (d.success ? 'ok' : 'fail');
      resultEl.innerHTML = `<div class="d-flex gap-3 align-items-center"><i class="bi ${d.success ? 'bi-check-circle-fill' : 'bi-x-octagon-fill'}" style="font-size:3rem"></i>
        <div><div class="fs-5 fw-bold">${d.success ? 'VALID' : 'DITOLAK'}</div><div>${esc(d.message)}</div>
        ${t ? `<div class="mt-1 small opacity-75">${esc(t.attendee_name)} · ${esc(t.ticket_name)} · ${esc(t.ticket_code)}</div>` : ''}</div></div>`;
      beep(d.success);
      if (d.summary) {
        document.getElementById('sIssued').textContent = d.summary.issued;
        document.getElementById('sUsed').textContent = d.summary.used;
        document.getElementById('sRemain').textContent = d.summary.remaining;
        document.getElementById('sBar').style.width = d.summary.pct + '%';
      }
      const li = document.createElement('li');
      li.className = 'list-group-item small d-flex justify-content-between';
      li.innerHTML = `<span><span class="badge rounded-pill text-bg-${d.success ? 'success' : 'danger'}">${d.success ? 'Berhasil' : 'Ditolak'}</span> ${esc(t ? t.attendee_name : '(tidak dikenal)')} <span class="text-secondary">${esc(d.message)}</span></span><span class="text-secondary">${new Date().toLocaleTimeString('id-ID')}</span>`;
      document.getElementById('history').prepend(li);
    } catch (e) {
      resultEl.className = 'scan-result fail'; resultEl.textContent = 'Gagal menghubungi server: ' + e.message;
    } finally { busy = false; }
  }

  document.getElementById('manualForm').addEventListener('submit', e => { e.preventDefault(); const i = document.getElementById('manualToken'); validate(i.value); i.value = ''; i.focus(); });
  document.getElementById('btnStart').addEventListener('click', async () => {
    scanner = scanner || new Html5Qrcode('reader');
    try {
      await scanner.start({ facingMode: 'environment' }, { fps: 10, qrbox: { width: 250, height: 250 } }, txt => validate(txt));
      btnStart.classList.add('d-none'); btnStop.classList.remove('d-none');
    } catch (e) { alert('Kamera tidak dapat diakses: ' + e); }
  });
  document.getElementById('btnStop').addEventListener('click', async () => { await scanner.stop(); btnStop.classList.add('d-none'); btnStart.classList.remove('d-none'); });
})();
</script>
<?= $this->endSection() ?>
