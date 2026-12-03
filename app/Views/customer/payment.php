<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $m = $payment['payment_method']; $pending = $payment['payment_status'] === 'pending' && $booking['status'] === 'pending'; ?>
<div class="container py-4" style="max-width:720px">
  <a href="<?= base_url('customer/bookings/' . $booking['booking_code']) ?>" class="small"><i class="bi bi-arrow-left"></i> Kembali ke pesanan</a>
  <div class="card mt-3">
    <div class="card-body p-4 text-center">
      <div class="text-secondary small">Total Pembayaran</div>
      <div class="display-6 fw-bold text-primary"><?= rupiah($payment['amount']) ?></div>
      <div class="mt-1"><?= status_badge($payment['payment_status']) ?></div>
      <?php if ($pending): ?><div class="mt-2">Bayar dalam <span class="countdown text-danger fs-5" data-countdown="<?= esc($booking['expired_at']) ?>" data-reload="1">--:--</span></div><?php endif ?>
    </div>
    <div class="card-body border-top p-4">
      <div class="d-flex justify-content-between mb-2"><span class="text-secondary">Metode</span><b><?= esc($methods[$m] ?? $m) ?></b></div>
      <div class="d-flex justify-content-between mb-2"><span class="text-secondary">Kode Booking</span><b><?= esc($booking['booking_code']) ?></b></div>
      <div class="d-flex justify-content-between mb-3"><span class="text-secondary">Referensi</span><span class="small"><?= esc($payment['payment_reference']) ?></span></div>
      <?php if ($m === 'qris' && $qr): ?>
        <div class="text-center"><img src="<?= $qr ?>" alt="QRIS" style="width:220px"><div class="small text-secondary mt-1">Pindai QRIS dengan aplikasi bank / e-wallet</div></div>
      <?php else: ?>
        <div class="bg-light rounded-3 p-3 text-center">
          <div class="small text-secondary"><?= str_starts_with($m, 'va') ? 'Nomor Virtual Account' : ($m === 'transfer' ? 'Rekening Tujuan' : 'Kode Pembayaran') ?></div>
          <div class="fs-4 fw-bold font-monospace" id="payCode"><?= esc($payment['payment_code']) ?></div>
          <button class="btn btn-sm btn-light border mt-1" onclick="navigator.clipboard.writeText(document.getElementById('payCode').innerText)"><i class="bi bi-clipboard"></i> Salin</button>
        </div>
        <?php if ($m === 'transfer'): ?><div class="alert alert-info small mt-3 mb-0">Transfer tepat sebesar <b><?= rupiah($payment['amount']) ?></b> dan cantumkan kode booking pada berita transfer. Pembayaran akan diverifikasi manual oleh admin/penyelenggara.</div><?php endif ?>
      <?php endif ?>
    </div>
    <?php if ($pending && $sandbox && $m !== 'transfer'): ?>
      <div class="card-body border-top p-4 bg-warning-subtle">
        <div class="fw-bold mb-1"><i class="bi bi-bug"></i> Mode Sandbox</div>
        <p class="small mb-3">Payment gateway riil belum dihubungkan. Tombol di bawah mengirim notifikasi ber-signature HMAC ke handler webhook yang sama seperti gateway sungguhan.</p>
        <div class="d-flex gap-2">
          <form method="post" action="<?= base_url('customer/payments/' . $payment['payment_reference'] . '/simulate') ?>"><?= csrf_field() ?><input type="hidden" name="status" value="paid"><button class="btn btn-success"><i class="bi bi-check-circle"></i> Simulasikan Bayar Berhasil</button></form>
          <form method="post" action="<?= base_url('customer/payments/' . $payment['payment_reference'] . '/simulate') ?>"><?= csrf_field() ?><input type="hidden" name="status" value="failed"><button class="btn btn-outline-danger">Gagal</button></form>
        </div>
      </div>
    <?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>
