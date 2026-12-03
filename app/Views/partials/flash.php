<?php if ($msg = session()->getFlashdata('success')): ?>
  <div class="alert alert-success alert-dismissible fade show d-flex gap-2" role="alert"><i class="bi bi-check-circle-fill"></i><div><?= esc($msg) ?></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif ?>
<?php if ($msg = session()->getFlashdata('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show d-flex gap-2" role="alert"><i class="bi bi-exclamation-triangle-fill"></i><div><?= esc($msg) ?></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif ?>
<?php if ($errs = session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong><i class="bi bi-exclamation-triangle-fill"></i> Periksa kembali isian Anda:</strong>
    <ul class="mb-0 mt-1"><?php foreach ((array) $errs as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif ?>
