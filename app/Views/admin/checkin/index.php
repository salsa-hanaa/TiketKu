<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<p class="text-secondary">Pilih acara untuk mulai memindai QR Code tiket peserta.</p>
<div class="row g-3">
  <?php foreach ($events as $e): $today = $e['event_date'] === date('Y-m-d'); ?>
    <div class="col-md-6 col-xl-4"><div class="card h-100 <?= $today ? 'border-warning border-2' : '' ?>"><div class="card-body">
      <?php if ($today): ?><span class="badge text-bg-warning mb-2">Hari ini</span><?php endif ?>
      <h6 class="fw-bold"><?= esc($e['event_name']) ?></h6>
      <div class="small text-secondary mb-3"><i class="bi bi-calendar3"></i> <?= tgl_indo($e['event_date'], true) ?> · <?= substr($e['start_time'], 0, 5) ?><br><i class="bi bi-geo-alt"></i> <?= esc($e['venue']) ?></div>
      <div class="d-flex gap-2"><a href="<?= base_url('admin/checkin/' . $e['id']) ?>" class="btn btn-accent flex-grow-1"><i class="bi bi-qr-code-scan"></i> Mulai Scan</a><a href="<?= base_url('admin/checkin/' . $e['id'] . '/attendance') ?>" class="btn btn-light border" title="Rekap"><i class="bi bi-clipboard-check"></i></a></div>
    </div></div></div>
  <?php endforeach ?>
  <?php if (! $events): ?><div class="col"><div class="card card-body text-center text-secondary py-5">Tidak ada acara aktif yang dapat Anda validasi.</div></div><?php endif ?>
</div>
<?= $this->endSection() ?>
