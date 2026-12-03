<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="hero" style="margin-top:-1rem">
  <div class="container position-relative" style="z-index:1">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <span class="badge text-bg-warning mb-3 px-3 py-2"><i class="bi bi-lightning-charge-fill"></i> E-ticket instan setelah bayar</span>
        <h1 class="mb-3">Temukan acara seru,<br>pesan tiketnya dalam hitungan menit.</h1>
        <p class="lead opacity-75 mb-0">Seminar, konser, workshop, festival, hingga kegiatan komunitas. Bayar dengan VA, QRIS, atau e-wallet, lalu masuk cukup dengan QR Code.</p>
      </div>
      <div class="col-lg-5 d-none d-lg-block text-center">
        <i class="bi bi-qr-code-scan" style="font-size:11rem;opacity:.25"></i>
      </div>
    </div>
  </div>
</section>

<div class="container">
  <form action="<?= base_url('events') ?>" method="get" class="hero-search">
    <div class="row g-2">
      <div class="col-md-5"><div class="input-group"><span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span><input type="text" name="q" class="form-control border-0" placeholder="Cari nama acara, lokasi..."></div></div>
      <div class="col-md-3"><select name="city" class="form-select border-0 bg-light"><option value="">Semua kota</option><?php foreach ($cities as $c): ?><option><?= esc($c) ?></option><?php endforeach ?></select></div>
      <div class="col-md-2"><select name="date" class="form-select border-0 bg-light"><option value="">Kapan saja</option><option value="week">7 hari ke depan</option><option value="month">30 hari ke depan</option></select></div>
      <div class="col-md-2 d-grid"><button class="btn btn-accent"><i class="bi bi-search"></i> Cari</button></div>
    </div>
  </form>

  <section class="mt-5">
    <h2 class="h4 section-title mb-3">Kategori</h2>
    <div class="d-flex flex-wrap gap-2">
      <?php foreach ($categories as $c): ?>
        <a href="<?= base_url('events?category=' . $c['slug']) ?>" class="category-chip"><i class="bi <?= esc($c['icon'] ?: 'bi-calendar-event') ?>"></i> <?= esc($c['category_name']) ?></a>
      <?php endforeach ?>
    </div>
  </section>

  <section class="mt-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
      <h2 class="h4 section-title mb-0"><i class="bi bi-calendar-event text-accent"></i> Event Mendatang</h2>
      <a href="<?= base_url('events') ?>">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
      <?php foreach ($popular as $e): ?><div class="col-sm-6 col-lg-4"><?= view('partials/event_card', ['e' => $e]) ?></div><?php endforeach ?>
      <?php if (! $popular): ?><div class="col"><div class="card card-body text-center text-secondary">Belum ada acara yang tayang.</div></div><?php endif ?>
    </div>
  </section>

  <section class="mt-5">
    <div class="row g-3 text-center">
      <?php foreach ([['bi-search', 'Pilih Acara', 'Cari & pilih kategori tiket'], ['bi-credit-card', 'Bayar Online', 'VA, QRIS, e-wallet, transfer'], ['bi-qr-code', 'Terima E-Ticket', 'QR Code unik per peserta'], ['bi-door-open', 'Scan & Masuk', 'Check-in cepat di lokasi']] as $i => [$ic, $t, $d]): ?>
        <div class="col-6 col-md-3"><div class="card card-body h-100"><div class="fs-2 text-accent"><i class="bi <?= $ic ?>"></i></div><div class="fw-bold"><?= $i + 1 ?>. <?= $t ?></div><div class="small text-secondary"><?= $d ?></div></div></div>
      <?php endforeach ?>
    </div>
  </section>
</div>
<?= $this->endSection() ?>
