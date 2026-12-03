<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
      <div class="card shadow-sm"><div class="card-body p-4 p-md-5"><?= $this->renderSection('form') ?></div></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
