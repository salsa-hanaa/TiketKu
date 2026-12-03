<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h1 class="h3 fw-bold">Halo, <?= esc(current_user()['name']) ?> 👋</h1>
  <p class="text-secondary">Kelola tiket dan pesanan Anda di sini.</p>
  <?= $this->include('customer/_nav') ?>
  <div class="row g-3 mb-4">
    <?php foreach ([['Total Pesanan', $stats['bookings'], 'bi-receipt', '#2563EB'], ['Menunggu Bayar', $stats['pending'], 'bi-hourglass-split', '#F59E0B'], ['Tiket Aktif', $stats['tickets'], 'bi-ticket-perforated', '#16A34A'], ['Total Belanja', rupiah($stats['spent']), 'bi-wallet2', '#123B72']] as [$l, $v, $i, $c]): ?>
      <div class="col-6 col-lg-3"><div class="card card-body stat-card"><div class="d-flex gap-3 align-items-center"><div class="icon" style="background:<?= $c ?>1a;color:<?= $c ?>"><i class="bi <?= $i ?>"></i></div><div><div class="small text-secondary"><?= $l ?></div><div class="value"><?= $v ?></div></div></div></div></div>
    <?php endforeach ?>
  </div>
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card h-100"><div class="card-header d-flex justify-content-between"><span>Tiket untuk acara mendatang</span><a href="<?= base_url('customer/tickets') ?>" class="small">Semua</a></div>
        <div class="list-group list-group-flush">
          <?php foreach ($upcoming as $t): ?>
            <a href="<?= base_url('customer/tickets/' . $t['ticket_code']) ?>" class="list-group-item list-group-item-action d-flex gap-3 align-items-center">
              <i class="bi bi-qr-code fs-3 text-primary"></i>
              <div class="flex-grow-1"><div class="fw-semibold"><?= esc($t['event_name']) ?></div><div class="small text-secondary"><?= tgl_indo($t['event_date'], true) ?> · <?= esc($t['ticket_name']) ?> · <?= esc($t['attendee_name']) ?></div></div>
              <i class="bi bi-chevron-right"></i>
            </a>
          <?php endforeach ?>
          <?php if (! $upcoming): ?><div class="list-group-item text-secondary py-4 text-center">Belum ada tiket. <a href="<?= base_url('events') ?>">Cari acara</a></div><?php endif ?>
        </div></div>
    </div>
    <div class="col-lg-6">
      <div class="card h-100"><div class="card-header d-flex justify-content-between"><span>Pesanan terbaru</span><a href="<?= base_url('customer/bookings') ?>" class="small">Semua</a></div>
        <div class="list-group list-group-flush">
          <?php foreach ($recent as $b): ?>
            <a href="<?= base_url('customer/bookings/' . $b['booking_code']) ?>" class="list-group-item list-group-item-action">
              <div class="d-flex justify-content-between"><span class="fw-semibold"><?= esc($b['booking_code']) ?></span><?= status_badge($b['status']) ?></div>
              <div class="small text-secondary"><?= esc($b['event_name']) ?> · <?= rupiah($b['total_amount']) ?></div>
            </a>
          <?php endforeach ?>
          <?php if (! $recent): ?><div class="list-group-item text-secondary py-4 text-center">Belum ada pesanan.</div><?php endif ?>
        </div></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
