<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<form class="card card-body mb-3" method="get"><div class="row g-2"><div class="col-md-6"><select name="event_id" class="form-select" onchange="this.form.submit()"><option value="">Semua acara</option><?php foreach ($events as $e): ?><option value="<?= $e['id'] ?>" <?= $eventId === (int) $e['id'] ? 'selected' : '' ?>><?= esc($e['event_name']) ?></option><?php endforeach ?></select></div></div></form>
<div class="card"><div class="card-body table-responsive"><table class="table align-middle datatable">
  <thead><tr><th>Kode Tiket</th><th>Peserta</th><th>Acara</th><th>Kategori</th><th>Booking</th><th>Status</th><th>Diterbitkan</th><th>Check-in</th></tr></thead>
  <tbody><?php foreach ($tickets as $t): ?>
    <tr><td class="font-monospace small"><?= esc($t['ticket_code']) ?></td><td><?= esc($t['attendee_name']) ?><div class="small text-secondary"><?= esc($t['attendee_email']) ?></div></td><td class="small"><?= esc($t['event_name']) ?></td><td class="small"><?= esc($t['ticket_name']) ?></td>
      <td class="small"><a href="<?= base_url('admin/bookings/' . $t['booking_code']) ?>"><?= esc($t['booking_code']) ?></a></td><td><?= status_badge($t['status']) ?></td><td class="small"><?= tgl_jam($t['issued_at']) ?></td><td class="small"><?= tgl_jam($t['used_at']) ?></td></tr>
  <?php endforeach ?></tbody></table></div></div>
<?= $this->endSection() ?>
