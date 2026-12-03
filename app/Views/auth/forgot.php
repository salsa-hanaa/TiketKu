<?= $this->extend('auth/_layout') ?>
<?= $this->section('form') ?>
<h1 class="h4 fw-bold mb-1">Lupa Password</h1>
<p class="text-secondary mb-4">Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat password baru (berlaku 1 jam).</p>
<form action="<?= base_url('forgot-password') ?>" method="post">
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required></div>
  <button class="btn btn-primary w-100 py-2">Kirim Tautan Reset</button>
</form>
<p class="text-center mt-4 mb-0 small"><a href="<?= base_url('login') ?>"><i class="bi bi-arrow-left"></i> Kembali ke login</a></p>
<?= $this->endSection() ?>
