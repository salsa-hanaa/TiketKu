<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php if ($pendingApproval): ?><div class="alert alert-warning d-flex justify-content-between align-items-center"><span><i class="bi bi-bell"></i> <b><?= $pendingApproval ?></b> acara menunggu persetujuan publikasi.</span><a href="<?= base_url('admin/events?status=pending') ?>" class="btn btn-sm btn-warning">Tinjau</a></div><?php endif ?>
<div class="row g-3 mb-4">
  <?php foreach ([
      [has_role('admin') ? 'Total Acara' : 'Acara Dikelola', $stats['events'], $stats['events_live'] . ' sedang tayang', 'bi-calendar-event', '#2563EB'],
      ['Tiket Terjual', number_format($stats['sold'], 0, ',', '.'), number_format($stats['available'], 0, ',', '.') . ' tiket tersedia', 'bi-ticket-perforated', '#16A34A'],
      ['Transaksi Lunas', number_format($stats['trx'], 0, ',', '.'), $stats['pending'] . ' menunggu bayar', 'bi-receipt', '#F59E0B'],
      ['Pendapatan', rupiah($stats['revenue']), $stats['checked_in'] . ' peserta check-in', 'bi-cash-stack', '#123B72'],
  ] as [$l, $v, $s, $i, $c]): ?>
    <div class="col-sm-6 col-xl-3"><div class="card card-body stat-card h-100"><div class="d-flex gap-3 align-items-center">
      <div class="icon" style="background:<?= $c ?>1a;color:<?= $c ?>"><i class="bi <?= $i ?>"></i></div>
      <div><div class="small text-secondary"><?= $l ?></div><div class="value"><?= $v ?></div><div class="small text-secondary"><?= $s ?></div></div>
    </div></div></div>
  <?php endforeach ?>
</div>
<div class="row g-4">
  <div class="col-xl-8"><div class="card h-100"><div class="card-header">Grafik Penjualan 14 Hari Terakhir</div><div class="card-body"><canvas id="salesChart" height="110"></canvas></div></div></div>
  <div class="col-xl-4"><div class="card h-100"><div class="card-header">Acara Populer</div>
    <ul class="list-group list-group-flush">
      <?php foreach ($popular as $p): $pct = $p['quota'] > 0 ? round($p['sold'] / $p['quota'] * 100) : 0; ?>
        <li class="list-group-item"><div class="d-flex justify-content-between small"><span class="fw-semibold text-truncate me-2"><?= esc($p['event_name']) ?></span><span><?= $p['sold'] ?>/<?= $p['quota'] ?></span></div>
          <div class="progress mt-1" style="height:6px"><div class="progress-bar bg-warning" style="width:<?= $pct ?>%"></div></div></li>
      <?php endforeach ?>
    </ul></div></div>
  <div class="col-12"><div class="card"><div class="card-header d-flex justify-content-between"><span>Transaksi Terbaru</span><a href="<?= base_url('admin/bookings') ?>" class="small">Semua</a></div>
    <div class="table-responsive"><table class="table align-middle mb-0">
      <thead><tr><th>Kode</th><th>Pemesan</th><th>Acara</th><th class="text-end">Total</th><th>Status</th><th>Waktu</th></tr></thead>
      <tbody><?php foreach ($recent as $r): ?>
        <tr><td><a href="<?= base_url('admin/bookings/' . $r['booking_code']) ?>"><?= esc($r['booking_code']) ?></a></td><td><?= esc($r['customer_name']) ?></td><td class="small"><?= esc($r['event_name']) ?></td><td class="text-end"><?= rupiah($r['total_amount']) ?></td><td><?= status_badge($r['status']) ?></td><td class="small"><?= tgl_jam($r['created_at']) ?></td></tr>
      <?php endforeach ?></tbody></table></div></div></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/chart.umd.min.js') ?>"></script>
<script>
const c = <?= json_encode($chart) ?>;
new Chart(document.getElementById('salesChart'), {
  data: { labels: c.labels, datasets: [
    { type: 'bar', label: 'Pendapatan (Rp)', data: c.revenue, backgroundColor: '#2563EB', borderRadius: 6, yAxisID: 'y' },
    { type: 'line', label: 'Transaksi', data: c.count, borderColor: '#F59E0B', backgroundColor: '#F59E0B', tension: .3, yAxisID: 'y1' }
  ]},
  options: { responsive: true, interaction: { mode: 'index', intersect: false },
    scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp' + (v/1000).toLocaleString('id-ID') + 'rb' } }, y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { precision: 0 } } } }
});
</script>
<?= $this->endSection() ?>
