<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap gap-2 align-items-center mb-3">
  <span class="fs-5"><?= status_badge($booking['status']) ?></span>
  <div class="ms-auto d-flex gap-2">
    <?php if ($booking['status'] === 'pending'): ?><form method="post" action="<?= base_url('admin/bookings/' . $booking['booking_code'] . '/cancel') ?>" data-confirm="Batalkan booking dan lepas kuota?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Batalkan Booking</button></form><?php endif ?>
    <?php if ($booking['status'] === 'paid' && has_role('admin')): ?><form method="post" action="<?= base_url('admin/bookings/' . $booking['booking_code'] . '/refund') ?>" data-confirm="Refund booking? Semua e-ticket akan dibatalkan."><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-arrow-counterclockwise"></i> Refund</button></form><?php endif ?>
  </div>
</div>
<div class="row g-4">
  <div class="col-lg-5"><div class="card"><div class="card-header">Ringkasan</div><div class="card-body small">
    <dl class="row mb-0">
      <dt class="col-5">Acara</dt><dd class="col-7"><?= esc($booking['event_name']) ?></dd>
      <dt class="col-5">Pemesan</dt><dd class="col-7"><?= esc($booking['customer_name']) ?><br><?= esc($booking['customer_email']) ?><br><?= esc($booking['customer_phone']) ?></dd>
      <dt class="col-5">Akun</dt><dd class="col-7"><?= esc($booking['user_name']) ?></dd>
      <dt class="col-5">Dipesan</dt><dd class="col-7"><?= tgl_jam($booking['booking_date']) ?></dd>
      <dt class="col-5">Batas bayar</dt><dd class="col-7"><?= tgl_jam($booking['expired_at']) ?></dd>
      <dt class="col-5">Dibayar</dt><dd class="col-7"><?= tgl_jam($booking['paid_at']) ?></dd>
    </dl><hr>
    <?php foreach ($items as $it): ?><div class="d-flex justify-content-between"><span><?= esc($it['ticket_name']) ?> × <?= $it['quantity'] ?></span><span><?= rupiah($it['subtotal']) ?></span></div><?php endforeach ?>
    <div class="d-flex justify-content-between"><span>Biaya admin</span><span><?= rupiah($booking['admin_fee']) ?></span></div>
    <div class="d-flex justify-content-between fw-bold fs-6 mt-1"><span>Total</span><span><?= rupiah($booking['total_amount']) ?></span></div>
  </div></div></div>
  <div class="col-lg-7">
    <div class="card mb-4"><div class="card-header">Pembayaran</div><div class="table-responsive"><table class="table table-sm align-middle mb-0">
      <thead><tr><th>Referensi</th><th>Metode</th><th>Status</th><th>Waktu</th><th></th></tr></thead>
      <tbody><?php foreach ($payments as $p): ?><tr><td class="small"><?= esc($p['payment_reference']) ?></td><td class="small"><?= esc($methods[$p['payment_method']] ?? $p['payment_method']) ?></td><td><?= status_badge($p['payment_status']) ?></td><td class="small"><?= tgl_jam($p['paid_at'] ?? $p['created_at']) ?></td>
        <td class="text-end text-nowrap"><?php if ($p['payment_status'] === 'pending'): ?>
          <form class="d-inline" method="post" action="<?= base_url('admin/payments/' . $p['id'] . '/verify') ?>" data-confirm="Konfirmasi dana <?= rupiah($p['amount']) ?> sudah diterima?"><?= csrf_field() ?><button class="btn btn-sm btn-success">Verifikasi</button></form>
          <form class="d-inline" method="post" action="<?= base_url('admin/payments/' . $p['id'] . '/reject') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Tolak</button></form><?php endif ?></td></tr>
      <?php endforeach ?><?php if (! $payments): ?><tr><td colspan="5" class="text-secondary small text-center py-3">Belum ada percobaan pembayaran.</td></tr><?php endif ?></tbody></table></div></div>
    <div class="card"><div class="card-header">E-Ticket</div><div class="table-responsive"><table class="table table-sm align-middle mb-0">
      <thead><tr><th>Kode</th><th>Peserta</th><th>Kategori</th><th>Status</th><th>Check-in</th></tr></thead>
      <tbody><?php foreach ($tickets as $t): ?><tr><td class="small font-monospace"><?= esc($t['ticket_code']) ?></td><td><?= esc($t['attendee_name']) ?></td><td class="small"><?= esc($t['ticket_name']) ?></td><td><?= status_badge($t['status']) ?></td><td class="small"><?= tgl_jam($t['used_at']) ?></td></tr><?php endforeach ?>
      <?php if (! $tickets): ?><tr><td colspan="5" class="text-secondary small text-center py-3">E-ticket terbit setelah pembayaran terverifikasi.</td></tr><?php endif ?></tbody></table></div></div>
  </div>
</div>
<?= $this->endSection() ?>
