<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<form class="card card-body mb-3" method="get"><div class="row g-2">
  <div class="col-md-5"><select name="event_id" class="form-select"><option value="">Semua acara</option><?php foreach ($events as $e): ?><option value="<?= $e['id'] ?>" <?= $eventId === (int) $e['id'] ? 'selected' : '' ?>><?= esc($e['event_name']) ?></option><?php endforeach ?></select></div>
  <div class="col-md-3"><select name="status" class="form-select"><option value="">Semua status</option><?php foreach (['pending', 'paid', 'expired', 'cancelled', 'refunded'] as $s): ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach ?></select></div>
  <div class="col-md-2 d-grid"><button class="btn btn-primary">Filter</button></div>
</div></form>
<div class="card"><div class="card-body table-responsive"><table class="table align-middle datatable">
  <thead><tr><th>Kode</th><th>Pemesan</th><th>Acara</th><th>Waktu Pesan</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead>
  <tbody><?php foreach ($bookings as $b): ?>
    <tr><td class="fw-semibold"><?= esc($b['booking_code']) ?></td><td><?= esc($b['customer_name']) ?><div class="small text-secondary"><?= esc($b['customer_email']) ?></div></td><td class="small"><?= esc($b['event_name']) ?></td>
      <td class="small" data-order="<?= $b['booking_date'] ?>"><?= tgl_jam($b['booking_date']) ?></td><td class="text-end" data-order="<?= $b['total_amount'] ?>"><?= rupiah($b['total_amount']) ?></td><td><?= status_badge($b['status']) ?></td>
      <td><a href="<?= base_url('admin/bookings/' . $b['booking_code']) ?>" class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></a></td></tr>
  <?php endforeach ?></tbody></table></div></div>
<?= $this->endSection() ?>
