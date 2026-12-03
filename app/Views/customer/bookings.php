<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h1 class="h3 fw-bold mb-3">Riwayat Pemesanan</h1>
  <?= $this->include('customer/_nav') ?>
  <div class="mb-3 d-flex flex-wrap gap-2">
    <?php foreach (['' => 'Semua', 'pending' => 'Menunggu Bayar', 'paid' => 'Lunas', 'expired' => 'Kedaluwarsa', 'cancelled' => 'Dibatalkan', 'refunded' => 'Refund'] as $k => $l): ?>
      <a href="?status=<?= $k ?>" class="btn btn-sm <?= $status === $k ? 'btn-primary' : 'btn-light border' ?>"><?= $l ?></a>
    <?php endforeach ?>
  </div>
  <div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Kode Booking</th><th>Acara</th><th>Tanggal Pesan</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($bookings as $b): ?>
      <tr>
        <td class="fw-semibold"><?= esc($b['booking_code']) ?></td>
        <td><?= esc($b['event_name']) ?><div class="small text-secondary"><?= tgl_indo($b['event_date']) ?></div></td>
        <td class="small"><?= tgl_jam($b['booking_date']) ?></td>
        <td class="text-end"><?= rupiah($b['total_amount']) ?></td>
        <td><?= status_badge($b['status']) ?><?php if ($b['status'] === 'pending'): ?><div class="small text-warning">s/d <?= date('H:i', strtotime($b['expired_at'])) ?></div><?php endif ?></td>
        <td class="text-end"><a href="<?= base_url('customer/bookings/' . $b['booking_code']) ?>" class="btn btn-sm <?= $b['status'] === 'pending' ? 'btn-accent' : 'btn-light border' ?>"><?= $b['status'] === 'pending' ? 'Bayar' : 'Detail' ?></a></td>
      </tr>
    <?php endforeach ?>
    <?php if (! $bookings): ?><tr><td colspan="6" class="text-center text-secondary py-5">Belum ada pesanan.</td></tr><?php endif ?>
    </tbody></table></div></div>
  <div class="mt-3"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>
