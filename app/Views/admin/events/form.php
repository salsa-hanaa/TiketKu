<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $e = $event ?? []; $v = static fn ($k, $d = '') => old($k, $e[$k] ?? $d); ?>
<form method="post" enctype="multipart/form-data" action="<?= base_url($event ? 'admin/events/' . $event['id'] : 'admin/events') ?>">
  <?= csrf_field() ?>
  <?php if ($event): ?><input type="hidden" name="_method" value="PUT"><?php endif ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card"><div class="card-header">Informasi Acara</div><div class="card-body row g-3">
        <div class="col-12"><label class="form-label">Nama acara *</label><input name="event_name" class="form-control" value="<?= esc($v('event_name')) ?>" required maxlength="200"></div>
        <div class="col-md-6"><label class="form-label">Kategori acara *</label><select name="category_id" class="form-select" required><option value="">- pilih -</option><?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (string) $v('category_id') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option><?php endforeach ?></select></div>
        <?php if (has_role('admin')): ?><div class="col-md-6"><label class="form-label">Organizer</label><select name="organizer_id" class="form-select"><option value="">(Saya sendiri)</option><?php foreach ($organizers as $o): ?><option value="<?= $o['id'] ?>" <?= (string) $v('organizer_id') === (string) $o['id'] ? 'selected' : '' ?>><?= esc($o['name']) ?></option><?php endforeach ?></select></div><?php endif ?>
        <div class="col-12"><label class="form-label">Deskripsi *</label><textarea name="description" rows="7" class="form-control" required><?= esc($v('description')) ?></textarea></div>
        <div class="col-md-4"><label class="form-label">Tanggal *</label><input type="date" name="event_date" class="form-control" value="<?= esc($v('event_date')) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Jam mulai *</label><input type="time" name="start_time" class="form-control" value="<?= esc(substr((string) $v('start_time'), 0, 5)) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Jam selesai</label><input type="time" name="end_time" class="form-control" value="<?= esc(substr((string) $v('end_time'), 0, 5)) ?>"></div>
        <div class="col-md-6"><label class="form-label">Nama venue *</label><input name="venue" class="form-control" value="<?= esc($v('venue')) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Kota *</label><input name="city" class="form-control" value="<?= esc($v('city')) ?>" required></div>
        <div class="col-12"><label class="form-label">Alamat lengkap *</label><textarea name="address" rows="2" class="form-control" required><?= esc($v('address')) ?></textarea></div>
      </div></div>
    </div>
    <div class="col-lg-4">
      <div class="card mb-4"><div class="card-header">Poster</div><div class="card-body">
        <img id="posterPreview" src="<?= poster_url($e['poster'] ?? null) ?>" class="w-100 rounded mb-2" style="aspect-ratio:16/9;object-fit:cover">
        <input type="file" name="poster" id="posterInput" class="form-control" accept="image/jpeg,image/png,image/webp">
        <div class="form-text">JPG/PNG/WEBP, maks <?= config('Tiketin')->posterMaxSize / 1024 ?> MB, rasio 16:9 disarankan.</div>
      </div></div>
      <div class="card"><div class="card-header">Publikasi</div><div class="card-body">
        <select name="status" class="form-select mb-2">
          <?php foreach (['draft' => 'Draft', 'published' => has_role('organizer') && config('Tiketin')->requireEventApproval && ($e['status'] ?? '') !== 'published' ? 'Ajukan Publikasi' : 'Published', 'archived' => 'Arsip', 'cancelled' => 'Dibatalkan'] as $k => $l): ?>
            <option value="<?= $k ?>" <?= $v('status', 'draft') === $k || ($k === 'published' && $v('status') === 'pending') ? 'selected' : '' ?>><?= $l ?></option>
          <?php endforeach ?>
        </select>
        <?php if (has_role('organizer') && config('Tiketin')->requireEventApproval): ?><div class="form-text mb-2">Acara baru perlu disetujui admin sebelum tayang.</div><?php endif ?>
        <button class="btn btn-primary w-100"><i class="bi bi-save"></i> Simpan</button>
        <a href="<?= base_url($event ? 'admin/events/' . $event['id'] : 'admin/events') ?>" class="btn btn-light border w-100 mt-2">Batal</a>
      </div></div>
    </div>
  </div>
</form>
<?= $this->endSection() ?>
