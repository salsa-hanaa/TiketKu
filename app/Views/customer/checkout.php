<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $oldAtt = old('attendees') ?? []; ?>
<div class="container py-4">
  <a href="<?= base_url('events/' . $event['slug']) ?>" class="small"><i class="bi bi-arrow-left"></i> Ubah pilihan tiket</a>
  <h1 class="h3 fw-bold my-3">Checkout</h1>
  <form action="<?= base_url('customer/bookings') ?>" method="post">
    <?= csrf_field() ?>
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card mb-4"><div class="card-header"><i class="bi bi-person-vcard"></i> Data Pemesan</div><div class="card-body row g-3">
          <div class="col-md-6"><label class="form-label">Nama lengkap</label><input name="customer_name" class="form-control" required value="<?= esc(old('customer_name', $profile['name'])) ?>"></div>
          <div class="col-md-6"><label class="form-label">Email (e-ticket dikirim ke sini)</label><input type="email" name="customer_email" class="form-control" required value="<?= esc(old('customer_email', $profile['email'])) ?>"></div>
          <div class="col-md-6"><label class="form-label">No. HP / WhatsApp</label><input name="customer_phone" class="form-control" required value="<?= esc(old('customer_phone', $profile['phone'] ?? '')) ?>"></div>
        </div></div>

        <div class="card mb-4"><div class="card-header"><i class="bi bi-people"></i> Data Peserta <span class="fw-normal small text-secondary">(1 tiket = 1 peserta; kosongkan untuk memakai data pemesan)</span></div><div class="card-body">
          <?php foreach ($lines as $l): ?>
            <h6 class="fw-bold mt-2"><?= esc($l['ticket_name']) ?> <span class="badge text-bg-light border"><?= $l['quantity'] ?> tiket</span></h6>
            <?php for ($i = 0; $i < $l['quantity']; $i++): $cid = $l['ticket_category_id']; ?>
              <div class="row g-2 mb-2">
                <div class="col-1 d-flex align-items-center justify-content-center text-secondary small">#<?= $i + 1 ?></div>
                <div class="col-11 col-md-5"><input name="attendees[<?= $cid ?>][<?= $i ?>][name]" class="form-control form-control-sm" placeholder="Nama peserta" value="<?= esc($oldAtt[$cid][$i]['name'] ?? '') ?>"></div>
                <div class="col-11 offset-1 offset-md-0 col-md-6"><input type="email" name="attendees[<?= $cid ?>][<?= $i ?>][email]" class="form-control form-control-sm" placeholder="Email peserta (opsional)" value="<?= esc($oldAtt[$cid][$i]['email'] ?? '') ?>"></div>
              </div>
            <?php endfor ?>
          <?php endforeach ?>
        </div></div>
      </div>

      <div class="col-lg-4">
        <div class="card sticky-summary">
          <img src="<?= poster_url($event['poster']) ?>" class="card-img-top" style="aspect-ratio:16/8;object-fit:cover" alt="">
          <div class="card-body">
            <h6 class="fw-bold"><?= esc($event['event_name']) ?></h6>
            <div class="small text-secondary mb-3"><i class="bi bi-calendar3"></i> <?= tgl_indo($event['event_date'], true) ?> · <?= substr($event['start_time'], 0, 5) ?><br><i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?></div>
            <?php foreach ($lines as $l): ?>
              <div class="d-flex justify-content-between small"><span><?= esc($l['ticket_name']) ?> × <?= $l['quantity'] ?></span><span><?= rupiah($l['subtotal']) ?></span></div>
            <?php endforeach ?>
            <hr class="my-2">
            <div class="d-flex justify-content-between small"><span>Subtotal</span><span><?= rupiah($summary['subtotal']) ?></span></div>
            <div class="d-flex justify-content-between small"><span>Biaya admin</span><span><?= rupiah($summary['admin_fee']) ?></span></div>
            <div class="d-flex justify-content-between small"><span>Diskon</span><span>-<?= rupiah($summary['discount']) ?></span></div>
            <div class="d-flex justify-content-between fw-bold fs-5 mt-2"><span>Total</span><span class="text-primary"><?= rupiah($summary['total']) ?></span></div>
            <div class="form-check mt-3 small"><input class="form-check-input" type="checkbox" name="agree" value="1" id="agree" required><label class="form-check-label" for="agree">Saya menyetujui syarat & ketentuan pembelian tiket.</label></div>
            <button class="btn btn-accent w-100 mt-3 py-2"><i class="bi bi-lock"></i> Buat Pesanan</button>
            <div class="small text-secondary text-center mt-2">Selesaikan pembayaran dalam <?= $timeout ?> menit setelah pesanan dibuat.</div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
