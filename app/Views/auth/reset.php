<?= $this->extend('auth/_layout') ?>
<?= $this->section('form') ?>
<h1 class="h4 fw-bold mb-4">Buat Password Baru</h1>
<form action="<?= base_url('reset-password') ?>" method="post">
  <?= csrf_field() ?>
  <input type="hidden" name="token" value="<?= esc($token) ?>">
  <div class="mb-3"><label class="form-label">Password baru</label><input type="password" name="password" class="form-control" minlength="8" required></div>
  <div class="mb-4"><label class="form-label">Ulangi password</label><input type="password" name="password_confirm" class="form-control" required></div>
  <button class="btn btn-primary w-100 py-2">Simpan Password</button>
</form>
<?= $this->endSection() ?>
