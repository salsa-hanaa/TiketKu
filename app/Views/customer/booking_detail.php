<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $pending = $booking['status'] === 'pending'; $activePay = array_values(array_filter($payments, fn ($p) => $p['payment_status'] === 'pending'))[0] ?? null; ?>
<div class="container py-4">
  <a href="<?= base_url('customer/bookings') ?>" class="small"><i class="bi bi-arrow-left"></i> Riwayat pesanan</a>
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 my-3">
    <div><h1 class="h4 fw-bold mb-0">Booking <?= esc($booking['booking_code']) ?></h1><div class="text-secondary small">Dibuat <?= tgl_jam($booking['booking_date']) ?></div></div>
    <div class="fs-5"><?= status_badge($booking['status']) ?></div>
  </div>

  <?php if ($pending): ?>
    <div class="alert alert-warning d-flex flex-wrap align-items-center gap-3">
      <i class="bi bi-hourglass-split fs-3"></i>
      <div class="flex-grow-1">Selesaikan pembayaran sebelum <b><?= tgl_jam($booking['expired_at']) ?></b>. Setelah itu pesanan otomatis dibatalkan dan kuota dilepas.</div>
      <div class="fs-3 countdown" data-countdown="<?= esc($booking['expired_at']) ?>" data-reload="1">--:--</div>
    </div>
  <?php endif ?>

  <div class="row g-4">
    <div class="col-lg-7">
      <?php if ($pending): ?>
        <?php if ($activePay): ?>
          <div class="card mb-4 border-primary"><div class="card-body d-flex justify-content-between align-items-center">
            <div><div class="small text-secondary">Pembayaran berjalan</div><b><?= esc($methods[$activePay['payment_method']] ?? $activePay['payment_method']) ?></b></div>
            <a class="btn btn-primary" href="<?= base_url('customer/payments/' . $activePay['payment_reference']) ?>">Lihat Instruksi</a>
          </div></div>
        <?php endif ?>
        <form action="<?= base_url('customer/payments') ?>" method="post" class="card mb-4">
          <?= csrf_field() ?><input type="hidden" name="booking_code" value="<?= esc($booking['booking_code']) ?>">
          <div class="card-header"><i class="bi bi-wallet2"></i> <?= $activePay ? 'Ganti Metode Pembayaran' : 'Pilih Metode Pembayaran' ?></div>
          <div class="card-body">
            <div class="row g-2">
              <?php foreach ($methods as $k => $label): ?>
                <div class="col-md-6"><input type="radio" class="btn-check" name="payment_method" id="m_<?= $k ?>" value="<?= $k ?>" required>
                  <label class="btn btn-outline-primary w-100 text-start" for="m_<?= $k ?>"><i class="bi <?= str_starts_with($k, 'va') ? 'bi-bank' : ($k === 'qris' ? 'bi-qr-code' : ($k === 'ewallet' ? 'bi-phone' : 'bi-cash-coin')) ?>"></i> <?= esc($label) ?></label></div>
              <?php endforeach ?>
            </div>
            <button class="btn btn-accent w-100 mt-3 py-2">Bayar <?= rupiah($booking['total_amount']) ?></button>
          </div>
        </form>
      <?php endif ?>

      <?php if ($tickets): ?>
        <div class="card mb-4"><div class="card-header d-flex justify-content-between align-items-center"><span><i class="bi bi-qr-code"></i> E-Ticket (<?= count($tickets) ?>)</span>
          <a href="<?= base_url('customer/bookings/' . $booking['booking_code'] . '/pdf') ?>" class="btn btn-sm btn-primary"><i class="bi bi-file-earmark-pdf"></i> Unduh Semua PDF</a></div>
          <div class="list-group list-group-flush">
            <?php foreach ($tickets as $t): ?>
              <a href="<?= base_url('customer/tickets/' . $t['ticket_code']) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div><div class="fw-semibold"><?= esc($t['attendee_name']) ?></div><div class="small text-secondary"><?= esc($t['ticket_code']) ?> · <?= esc($t['ticket_name']) ?></div></div>
                <?= status_badge($t['status']) ?>
              </a>
            <?php endforeach ?>
          </div></div>
      <?php endif ?>

      <?php if ($payments): ?>
        <div class="card"><div class="card-header"><i class="bi bi-clock-history"></i> Histori Pembayaran</div>
          <div class="table-responsive"><table class="table table-sm mb-0 align-middle">
            <thead><tr><th>Referensi</th><th>Metode</th><th>Status</th><th>Waktu</th><th></th></tr></thead>
            <tbody><?php foreach ($payments as $p): ?>
              <tr><td class="small"><?= esc($p['payment_reference']) ?></td><td class="small"><?= esc($methods[$p['payment_method']] ?? $p['payment_method']) ?></td><td><?= status_badge($p['payment_status']) ?></td><td class="small"><?= tgl_jam($p['paid_at'] ?? $p['created_at']) ?></td>
                <td class="text-end"><?php if ($p['payment_status'] === 'paid'): ?><a target="_blank" href="<?= base_url('customer/payments/' . $p['payment_reference'] . '/receipt') ?>" class="btn btn-sm btn-light border"><i class="bi bi-receipt"></i> Bukti</a><?php endif ?></td></tr>
            <?php endforeach ?></tbody></table></div></div>
      <?php endif ?>
    </div>

    <div class="col-lg-5">
      <div class="card">
        <div class="card-header">Ringkasan Tagihan</div>
        <div class="card-body">
          <h6 class="fw-bold mb-1"><?= esc($booking['event_name']) ?></h6>
          <div class="small text-secondary mb-3"><?= tgl_indo($booking['event_date'], true) ?> · <?= substr($booking['start_time'], 0, 5) ?> · <?= esc($booking['venue']) ?></div>
          <?php foreach ($items as $it): ?>
            <div class="d-flex justify-content-between small"><span><?= esc($it['ticket_name']) ?> × <?= $it['quantity'] ?> <span class="text-secondary">(@<?= rupiah($it['unit_price']) ?>)</span></span><span><?= rupiah($it['subtotal']) ?></span></div>
          <?php endforeach ?>
          <hr class="my-2">
          <div class="d-flex justify-content-between small"><span>Subtotal</span><span><?= rupiah($booking['subtotal']) ?></span></div>
          <div class="d-flex justify-content-between small"><span>Biaya admin</span><span><?= rupiah($booking['admin_fee']) ?></span></div>
          <div class="d-flex justify-content-between small"><span>Diskon</span><span>-<?= rupiah($booking['discount']) ?></span></div>
          <div class="d-flex justify-content-between fw-bold fs-5 mt-2"><span>Total</span><span class="text-primary"><?= rupiah($booking['total_amount']) ?></span></div>
          <hr>
          <div class="small"><div class="text-secondary">Pemesan</div><?= esc($booking['customer_name']) ?><br><?= esc($booking['customer_email']) ?> · <?= esc($booking['customer_phone']) ?></div>
        </div>
        <?php if ($pending): ?>
          <div class="card-footer bg-white"><form action="<?= base_url('customer/bookings/' . $booking['booking_code'] . '/cancel') ?>" method="post" data-confirm="Batalkan pesanan ini?"><?= csrf_field() ?><button class="btn btn-link text-danger p-0 small">Batalkan pesanan</button></form></div>
        <?php endif ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
