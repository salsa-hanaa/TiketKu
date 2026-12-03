<!doctype html>
<html lang="id"><head><?= view('partials/head', ['title' => 'Bukti Transaksi ' . $payment['payment_reference']]) ?>
<style>@media print {.no-print{display:none}} body{background:#fff}</style></head>
<body><div class="container py-4" style="max-width:640px">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div class="brand"><i class="bi bi-ticket-perforated-fill text-accent"></i> TiketKu</div>
    <button class="btn btn-primary no-print" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
  </div>
  <h1 class="h4 fw-bold">Bukti Transaksi</h1>
  <p class="text-success fw-semibold"><i class="bi bi-check-circle-fill"></i> PEMBAYARAN BERHASIL</p>
  <table class="table table-sm">
    <tr><td class="text-secondary">No. Referensi</td><td class="text-end"><?= esc($payment['payment_reference']) ?></td></tr>
    <tr><td class="text-secondary">Kode Booking</td><td class="text-end"><?= esc($booking['booking_code']) ?></td></tr>
    <tr><td class="text-secondary">Waktu Bayar</td><td class="text-end"><?= tgl_jam($payment['paid_at']) ?> WIB</td></tr>
    <tr><td class="text-secondary">Metode</td><td class="text-end"><?= esc($methods[$payment['payment_method']] ?? $payment['payment_method']) ?></td></tr>
    <tr><td class="text-secondary">Pemesan</td><td class="text-end"><?= esc($booking['customer_name']) ?></td></tr>
    <tr><td class="text-secondary">Acara</td><td class="text-end"><?= esc($booking['event_name']) ?><br><small><?= tgl_indo($booking['event_date']) ?></small></td></tr>
  </table>
  <table class="table table-sm">
    <thead><tr><th>Item</th><th class="text-center">Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
    <?php foreach ($items as $it): ?><tr><td><?= esc($it['ticket_name']) ?></td><td class="text-center"><?= $it['quantity'] ?></td><td class="text-end"><?= rupiah($it['unit_price']) ?></td><td class="text-end"><?= rupiah($it['subtotal']) ?></td></tr><?php endforeach ?>
    <tr><td colspan="3" class="text-end">Biaya admin</td><td class="text-end"><?= rupiah($booking['admin_fee']) ?></td></tr>
    <tr><td colspan="3" class="text-end">Diskon</td><td class="text-end">-<?= rupiah($booking['discount']) ?></td></tr>
    <tr class="fw-bold"><td colspan="3" class="text-end">TOTAL DIBAYAR</td><td class="text-end"><?= rupiah($payment['amount']) ?></td></tr>
  </table>
  <p class="small text-secondary">Dokumen ini dibuat otomatis oleh sistem TiketKu dan sah tanpa tanda tangan.</p>
</div></body></html>
