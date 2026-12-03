<?= $this->extend('auth/_layout') ?>
<?= $this->section('form') ?>
<h1 class="h4 fw-bold mb-1">Buat Akun</h1>
<p class="text-secondary mb-4">Daftar gratis untuk mulai memesan tiket.</p>
<form action="<?= base_url('auth/register') ?>" method="post">
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Nama lengkap</label><input type="text" name="name" class="form-control" value="<?= esc(old('name')) ?>" required maxlength="100"></div>
  <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required></div>
  <div class="mb-3"><label class="form-label">No. HP <span class="text-secondary">(opsional)</span></label><input type="tel" name="phone" class="form-control" value="<?= esc(old('phone')) ?>"></div>
  <div class="row g-3 mb-4">
    <div class="col-sm-6"><label class="form-label">Password</label><input type="password" name="password" class="form-control" minlength="8" required><div class="form-text">Minimal 8 karakter</div></div>
    <div class="col-sm-6"><label class="form-label">Ulangi password</label><input type="password" name="password_confirm" class="form-control" required></div>
  </div>
  <button class="btn btn-primary w-100 py-2">Daftar</button>
</form>
<p class="text-center mt-4 mb-0 small">Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk</a></p>
<?= $this->endSection() ?>
