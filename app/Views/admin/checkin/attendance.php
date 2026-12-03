<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-4">
  <div class="col-md-8"><h5 class="fw-bold mb-0"><?= esc($event['event_name']) ?></h5><div class="small text-secondary"><?= tgl_indo($event['event_date'], true) ?> · <?= esc($event['venue']) ?></div></div>
  <div class="col-md-4 text-md-end"><a href="<?= base_url('admin/checkin/' . $event['id']) ?>" class="btn btn-accent"><i class="bi bi-qr-code-scan"></i> Scan</a>
    <?php if (has_role('admin', 'organizer')): ?><a href="<?= base_url('admin/reports/export/excel?type=attendees&event_id=' . $event['id']) ?>" class="btn btn-light border"><i class="bi bi-file-earmark-excel"></i> Excel</a><?php endif ?></div>
</div>
<div class="row g-3 mb-4">
  <?php foreach ([['Tiket Terbit', $summary['issued'], 'primary'], ['Hadir', $summary['used'], 'success'], ['Belum Hadir', $summary['remaining'], 'warning'], ['Kehadiran', $summary['pct'] . '%', 'info']] as [$l, $v, $c]): ?>
    <div class="col-6 col-md-3"><div class="card card-body text-center"><div class="small text-secondary"><?= $l ?></div><div class="fs-3 fw-bold text-<?= $c ?>"><?= $v ?></div></div></div>
  <?php endforeach ?>
</div>
<div class="card"><div class="card-header">Log Pemindaian</div><div class="card-body table-responsive"><table class="table align-middle datatable small">
  <thead><tr><th>Waktu</th><th>Status</th><th>Peserta</th><th>Kode Tiket</th><th>Petugas</th><th>Keterangan</th></tr></thead>
  <tbody><?php foreach ($history as $h): ?><tr><td data-order="<?= $h['id'] ?>"><?= tgl_jam($h['checkin_time']) ?></td><td><?= status_badge($h['status']) ?></td><td><?= esc($h['attendee_name'] ?? '-') ?></td><td class="font-monospace"><?= esc($h['ticket_code'] ?? '-') ?></td><td><?= esc($h['officer_name']) ?></td><td><?= esc($h['message']) ?></td></tr><?php endforeach ?></tbody>
</table></div></div>
<?= $this->endSection() ?>
