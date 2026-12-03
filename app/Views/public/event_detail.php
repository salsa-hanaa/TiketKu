<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <nav class="small mb-3"><a href="<?= base_url('events') ?>"><i class="bi bi-arrow-left"></i> Semua acara</a></nav>
  <?php if ($event['status'] !== 'published'): ?><div class="alert alert-warning"><i class="bi bi-eye"></i> Mode pratinjau — acara berstatus <b><?= esc($event['status']) ?></b> dan belum tampil ke publik.</div><?php endif ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <img src="<?= poster_url($event['poster']) ?>" class="w-100 rounded-4 mb-4 shadow-sm" style="aspect-ratio:16/9;object-fit:cover" alt="Poster <?= esc($event['event_name']) ?>">
      <span class="badge rounded-pill text-bg-light border mb-2"><?= esc($event['category_name']) ?></span>
      <h1 class="h2 fw-bold"><?= esc($event['event_name']) ?></h1>
      <div class="text-secondary mb-4">Diselenggarakan oleh <b><?= esc($event['organizer_name']) ?></b></div>
      <div class="row g-3 mb-4">
        <div class="col-md-6"><div class="card card-body h-100"><div class="d-flex gap-3"><i class="bi bi-calendar3 fs-3 text-accent"></i><div><div class="small text-secondary">Tanggal & Waktu</div><div class="fw-semibold"><?= tgl_indo($event['event_date'], true) ?></div><div><?= substr($event['start_time'], 0, 5) ?><?= $event['end_time'] ? ' – ' . substr($event['end_time'], 0, 5) : '' ?> WIB</div></div></div></div></div>
        <div class="col-md-6"><div class="card card-body h-100"><div class="d-flex gap-3"><i class="bi bi-geo-alt fs-3 text-accent"></i><div><div class="small text-secondary">Lokasi</div><div class="fw-semibold"><?= esc($event['venue']) ?></div><div class="small"><?= esc($event['address']) ?></div><a class="small" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($event['venue'] . ' ' . $event['address']) ?>">Buka di Maps <i class="bi bi-box-arrow-up-right"></i></a></div></div></div></div>
      </div>
      <div class="card"><div class="card-header">Deskripsi Acara</div><div class="card-body" style="white-space:pre-line"><?= esc($event['description']) ?></div></div>
    </div>

    <div class="col-lg-4">
      <div class="sticky-summary">
        <form id="ticketForm" action="<?= base_url('customer/checkout') ?>" method="post" data-fee="<?= (int) $adminFee ?>" class="card">
          <?= csrf_field() ?>
          <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
          <div class="card-header"><i class="bi bi-ticket-perforated"></i> Pilih Tiket</div>
          <div class="card-body d-flex flex-column gap-2">
            <?php if ($isPast): ?><div class="alert alert-secondary mb-0">Acara ini sudah berlangsung.</div><?php endif ?>
            <?php foreach ($tickets as $t): $avail = \App\Models\TicketCategoryModel::available($t); $max = min($avail, (int) $t['max_per_order']); $on = $t['state'] === 'onsale' && ! $isPast; ?>
              <div class="ticket-option <?= $on ? '' : 'disabled' ?>">
                <div class="d-flex justify-content-between">
                  <div><div class="fw-semibold"><?= esc($t['ticket_name']) ?></div><?php if ($t['description']): ?><div class="small text-secondary"><?= esc($t['description']) ?></div><?php endif ?></div>
                  <?= status_badge($t['state']) ?>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                  <div><div class="price"><?= (float) $t['price'] == 0 ? 'Gratis' : rupiah($t['price']) ?></div>
                    <div class="small text-secondary">Sisa <?= number_format($avail, 0, ',', '.') ?> · maks <?= (int) $t['max_per_order'] ?>/pesanan</div>
                    <?php if ($t['state'] === 'upcoming'): ?><div class="small text-info">Dibuka <?= tgl_jam($t['sale_start']) ?></div><?php endif ?></div>
                  <?php if ($on): ?>
                    <div class="qty-control"><button type="button" data-op="minus">−</button><input type="number" name="qty[<?= $t['id'] ?>]" value="0" min="0" max="<?= $max ?>" data-price="<?= (float) $t['price'] ?>" readonly><button type="button" data-op="plus">+</button></div>
                  <?php endif ?>
                </div>
              </div>
            <?php endforeach ?>
            <?php if (! $tickets): ?><div class="text-secondary small">Kategori tiket belum tersedia.</div><?php endif ?>
          </div>
          <div class="card-body border-top small">
            <div class="d-flex justify-content-between"><span>Jumlah tiket</span><span id="sumQty">0</span></div>
            <div class="d-flex justify-content-between"><span>Subtotal</span><span id="sumSubtotal">Rp0</span></div>
            <div class="d-flex justify-content-between"><span>Biaya admin</span><span id="sumFee">Rp0</span></div>
            <hr class="my-2"><div class="d-flex justify-content-between fs-6 fw-bold"><span>Total</span><span id="sumTotal" class="text-primary">Rp0</span></div>
            <button id="btnCheckout" class="btn btn-accent w-100 mt-3 py-2" disabled><i class="bi bi-bag-check"></i> <?= current_user() ? 'Pesan Sekarang' : 'Login & Pesan' ?></button>
            <div class="text-center small text-secondary mt-2"><i class="bi bi-shield-lock"></i> Kuota dikunci <?= config('Tiketin')->paymentTimeoutMinutes ?> menit saat booking</div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php if ($related): ?>
    <h2 class="h5 fw-bold mt-5 mb-3">Acara serupa</h2>
    <div class="row g-4"><?php foreach ($related as $e): ?><div class="col-md-4"><?= view('partials/event_card', ['e' => $e]) ?></div><?php endforeach ?></div>
  <?php endif ?>
</div>
<?= $this->endSection() ?>
