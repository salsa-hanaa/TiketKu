<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h1 class="h3 fw-bold mb-3">Jelajahi Acara</h1>
  <form class="card card-body mb-4" method="get">
    <div class="row g-2">
      <div class="col-md-4"><input type="text" name="q" value="<?= esc($filters['q']) ?>" class="form-control" placeholder="Cari acara, venue, kota..."></div>
      <div class="col-6 col-md-2"><select name="category" class="form-select"><option value="">Semua kategori</option><?php foreach ($categories as $c): ?><option value="<?= esc($c['slug']) ?>" <?= $filters['category'] === $c['slug'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option><?php endforeach ?></select></div>
      <div class="col-6 col-md-2"><select name="city" class="form-select"><option value="">Semua kota</option><?php foreach ($cities as $c): ?><option <?= $filters['city'] === $c ? 'selected' : '' ?>><?= esc($c) ?></option><?php endforeach ?></select></div>
      <div class="col-6 col-md-2"><select name="date" class="form-select"><option value="">Kapan saja</option><option value="week" <?= $filters['date'] === 'week' ? 'selected' : '' ?>>7 hari</option><option value="month" <?= $filters['date'] === 'month' ? 'selected' : '' ?>>30 hari</option></select></div>
      <div class="col-6 col-md-2"><select name="sort" class="form-select"><option value="">Tanggal terdekat</option><option value="popular" <?= $filters['sort'] === 'popular' ? 'selected' : '' ?>>Terpopuler</option><option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Harga terendah</option><option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Harga tertinggi</option></select></div>
    </div>
    <div class="mt-2 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-funnel"></i> Terapkan</button><a href="<?= base_url('events') ?>" class="btn btn-light border">Reset</a></div>
  </form>
  <div class="row g-4">
    <?php foreach ($events as $e): ?><div class="col-sm-6 col-lg-4"><?= view('partials/event_card', ['e' => $e]) ?></div><?php endforeach ?>
    <?php if (! $events): ?><div class="col"><div class="card card-body text-center py-5 text-secondary"><i class="bi bi-calendar-x fs-1"></i><p class="mb-0 mt-2">Tidak ada acara yang cocok dengan filter Anda.</p></div></div><?php endif ?>
  </div>
  <div class="mt-4 d-flex justify-content-center"><?= $pager->links('default', 'default_full') ?></div>
</div>
<?= $this->endSection() ?>
