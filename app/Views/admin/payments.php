<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap gap-1 mb-3">
  <?php foreach (['' => 'Semua', 'pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed', 'expired' => 'Expired', 'refunded' => 'Refunded'] as $k => $l): ?><a href="?status=<?= $k ?>" class="btn btn-sm <?= $status === $k ? 'btn-primary' : 'btn-light border' ?>"><?= $l ?></a><?php endforeach ?>
</div>
<div class="card"><div class="card-body table-responsive"><table class="table align-middle datatable">
  <thead><tr><th>Referensi</th><th>Booking</th><th>Acara</th><th>Metode</th><th class="text-end">Nominal</th><th>Status</th><th>Dibuat</th><th></th></tr></thead>
  <tbody><?php foreach ($payments as $p): ?>
    <tr><td class="small"><?= esc($p['payment_reference']) ?></td><td><a href="<?= base_url('admin/bookings/' . $p['booking_code']) ?>"><?= esc($p['booking_code']) ?></a><div class="small text-secondary"><?= esc($p['customer_name']) ?></div></td><td class="small"><?= esc($p['event_name']) ?></td>
      <td class="small"><?= esc($methods[$p['payment_method']] ?? $p['payment_method']) ?></td><td class="text-end"><?= rupiah($p['amount']) ?></td><td><?= status_badge($p['payment_status']) ?></td><td class="small" data-order="<?= $p['created_at'] ?>"><?= tgl_jam($p['created_at']) ?></td>
      <td class="text-nowrap"><?php if ($p['payment_status'] === 'pending'): ?><form class="d-inline" method="post" action="<?= base_url('admin/payments/' . $p['id'] . '/verify') ?>" data-confirm="Konfirmasi dana <?= rupiah($p['amount']) ?> sudah diterima?"><?= csrf_field() ?><button class="btn btn-sm btn-success" title="Verifikasi manual"><i class="bi bi-check2"></i></button></form>
        <form class="d-inline" method="post" action="<?= base_url('admin/payments/' . $p['id'] . '/reject') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" title="Tolak"><i class="bi bi-x"></i></button></form><?php endif ?></td></tr>
  <?php endforeach ?></tbody></table></div></div>
<?= $this->endSection() ?>
