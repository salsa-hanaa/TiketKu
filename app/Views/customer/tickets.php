<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h1 class="h3 fw-bold mb-3">Tiket Saya</h1>
  <?= $this->include('customer/_nav') ?>
  <div class="mb-3 d-flex gap-2">
    <a href="?filter=upcoming" class="btn btn-sm <?= $filter === 'upcoming' ? 'btn-primary' : 'btn-light border' ?>">Akan Datang</a>
    <a href="?filter=past" class="btn btn-sm <?= $filter === 'past' ? 'btn-primary' : 'btn-light border' ?>">Sudah Lewat / Digunakan</a>
  </div>
  <div class="row g-3">
    <?php foreach ($tickets as $t): ?>
      <div class="col-md-6 col-lg-4">
        <a href="<?= base_url('customer/tickets/' . $t['ticket_code']) ?>" class="eticket d-block text-reset h-100">
          <div class="top"><div class="small opacity-75"><?= esc($t['ticket_name']) ?></div><div class="fw-bold text-truncate"><?= esc($t['event_name']) ?></div></div>
          <div class="perf"></div>
          <div class="p-3 d-flex justify-content-between align-items-end">
            <div class="small"><div class="fw-semibold"><?= esc($t['attendee_name']) ?></div><div class="text-secondary"><?= tgl_indo($t['event_date'], true) ?> · <?= substr($t['start_time'], 0, 5) ?></div><div class="text-secondary font-monospace"><?= esc($t['ticket_code']) ?></div></div>
            <div class="text-end"><?= status_badge($t['status']) ?><div class="fs-2 text-primary"><i class="bi bi-qr-code"></i></div></div>
          </div>
        </a>
      </div>
    <?php endforeach ?>
    <?php if (! $tickets): ?><div class="col"><div class="card card-body text-center text-secondary py-5"><i class="bi bi-ticket-perforated fs-1"></i><p class="mt-2 mb-0">Tidak ada tiket di sini. <a href="<?= base_url('events') ?>">Cari acara</a></p></div></div><?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>
