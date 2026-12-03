<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4" style="max-width:520px">
  <a href="<?= base_url('customer/tickets') ?>" class="small"><i class="bi bi-arrow-left"></i> Tiket saya</a>
  <div class="eticket mt-3 shadow-sm">
    <div class="top">
      <div class="d-flex justify-content-between"><span class="small opacity-75">E-TICKET</span><span class="badge text-bg-warning"><?= esc($ticket['ticket_name']) ?></span></div>
      <h1 class="h5 fw-bold mt-2 mb-0"><?= esc($ticket['event_name']) ?></h1>
    </div>
    <div class="p-4 text-center qr-box">
      <?php if ($qr): ?>
        <img src="<?= $qr ?>" alt="QR Code tiket">
        <div class="small text-secondary mt-2">Tunjukkan QR ini kepada petugas saat check-in.<br>Jangan bagikan QR ke orang lain.</div>
      <?php else: ?>
        <div class="py-4"><i class="bi <?= $ticket['status'] === 'used' ? 'bi-check2-circle text-primary' : 'bi-x-circle text-danger' ?>" style="font-size:5rem"></i>
          <div class="fw-bold"><?= $ticket['status'] === 'used' ? 'Tiket sudah digunakan' : 'Tiket dibatalkan' ?></div>
          <?php if ($ticket['used_at']): ?><div class="small text-secondary">Check-in: <?= tgl_jam($ticket['used_at']) ?></div><?php endif ?></div>
      <?php endif ?>
    </div>
    <div class="perf"></div>
    <div class="p-4">
      <div class="row g-3 small">
        <div class="col-6"><div class="text-secondary">Nama Peserta</div><div class="fw-semibold"><?= esc($ticket['attendee_name']) ?></div></div>
        <div class="col-6"><div class="text-secondary">Status</div><?= status_badge($ticket['status']) ?></div>
        <div class="col-6"><div class="text-secondary">Nomor Tiket</div><div class="fw-semibold font-monospace"><?= esc($ticket['ticket_code']) ?></div></div>
        <div class="col-6"><div class="text-secondary">Nomor Booking</div><div class="fw-semibold"><?= esc($ticket['booking_code']) ?></div></div>
        <div class="col-6"><div class="text-secondary">Tanggal</div><div class="fw-semibold"><?= tgl_indo($ticket['event_date'], true) ?></div></div>
        <div class="col-6"><div class="text-secondary">Waktu</div><div class="fw-semibold"><?= substr($ticket['start_time'], 0, 5) ?><?= $ticket['end_time'] ? ' – ' . substr($ticket['end_time'], 0, 5) : '' ?> WIB</div></div>
        <div class="col-12"><div class="text-secondary">Lokasi</div><div class="fw-semibold"><?= esc($ticket['venue']) ?></div><div><?= esc($ticket['address']) ?></div></div>
      </div>
      <?php if ($ticket['status'] !== 'cancelled'): ?><a href="<?= base_url('customer/tickets/' . $ticket['ticket_code'] . '/pdf') ?>" class="btn btn-primary w-100 mt-4"><i class="bi bi-file-earmark-pdf"></i> Unduh PDF</a><?php endif ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
