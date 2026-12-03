<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="card"><div class="card-header"><i class="bi bi-calendar-check"></i> Acara yang Ditugaskan</div>
      <div class="list-group list-group-flush">
        <?php foreach ($events as $e): ?>
          <div class="list-group-item d-flex justify-content-between align-items-center gap-2">
            <div><div class="fw-semibold"><?= esc($e['event_name']) ?></div><div class="small text-secondary"><?= tgl_indo($e['event_date'], true) ?> · <?= substr($e['start_time'], 0, 5) ?> · <?= esc($e['venue']) ?></div></div>
            <a href="<?= base_url('admin/checkin/' . $e['id']) ?>" class="btn btn-accent"><i class="bi bi-qr-code-scan"></i> Scan</a>
          </div>
        <?php endforeach ?>
        <?php if (! $events): ?><div class="list-group-item text-secondary py-4 text-center">Belum ada acara yang ditugaskan kepada Anda.</div><?php endif ?>
      </div></div>
  </div>
  <div class="col-lg-5">
    <div class="card"><div class="card-header">Riwayat Scan Saya</div>
      <ul class="list-group list-group-flush">
        <?php foreach ($history as $h): ?><li class="list-group-item small d-flex justify-content-between"><div><?= status_badge($h['status']) ?> <?= esc($h['attendee_name'] ?? '-') ?><div class="text-secondary"><?= esc($h['event_name']) ?> · <?= esc($h['message']) ?></div></div><span class="text-secondary"><?= date('H:i', strtotime($h['checkin_time'])) ?></span></li><?php endforeach ?>
        <?php if (! $history): ?><li class="list-group-item small text-secondary">Belum ada.</li><?php endif ?>
      </ul></div>
  </div>
</div>
<?= $this->endSection() ?>
