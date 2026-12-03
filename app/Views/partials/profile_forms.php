<div class="row g-4">
  <div class="col-lg-6">
    <form method="post" action="<?= $action ?>" class="card mb-4"><?= csrf_field() ?>
      <div class="card-header">Data Akun</div>
      <div class="card-body">
        <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="<?= esc(old('name', $profile['name'])) ?>" required></div>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= esc(old('email', $profile['email'])) ?>" required></div>
        <div class="mb-3"><label class="form-label">No. HP</label><input name="phone" class="form-control" value="<?= esc(old('phone', $profile['phone'] ?? '')) ?>"></div>
        <button class="btn btn-primary">Simpan</button>
      </div>
    </form>
    <form method="post" action="<?= $action ?>/password" class="card"><?= csrf_field() ?>
      <div class="card-header">Ubah Password</div>
      <div class="card-body">
        <div class="mb-3"><label class="form-label">Password saat ini</label><input type="password" name="current_password" class="form-control" required></div>
        <div class="row g-3 mb-3"><div class="col-sm-6"><label class="form-label">Password baru</label><input type="password" name="password" minlength="8" class="form-control" required></div>
          <div class="col-sm-6"><label class="form-label">Ulangi</label><input type="password" name="password_confirm" class="form-control" required></div></div>
        <button class="btn btn-primary">Ubah Password</button>
      </div>
    </form>
  </div>
  <div class="col-lg-6">
    <div class="card"><div class="card-header">Riwayat Aktivitas</div>
      <ul class="list-group list-group-flush">
        <?php foreach ($activities as $a): ?><li class="list-group-item small"><div class="d-flex justify-content-between"><span class="fw-semibold"><?= esc($a['activity']) ?></span><span class="text-secondary"><?= tgl_jam($a['created_at']) ?></span></div><div class="text-secondary"><?= esc($a['description']) ?> · IP <?= esc($a['ip_address']) ?></div></li><?php endforeach ?>
        <?php if (! $activities): ?><li class="list-group-item text-secondary small">Belum ada aktivitas.</li><?php endif ?>
      </ul></div>
  </div>
</div>
