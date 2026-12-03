<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $x = $u ?? []; $v = static fn ($k, $d = '') => old($k, $x[$k] ?? $d); $self = $u && (int) $u['id'] === current_user()['id']; ?>
<form method="post" action="<?= base_url($u ? 'admin/users/' . $u['id'] : 'admin/users') ?>" class="card" style="max-width:720px">
  <?= csrf_field() ?><?php if ($u): ?><input type="hidden" name="_method" value="PUT"><?php endif ?>
  <div class="card-body row g-3">
    <div class="col-md-6"><label class="form-label">Nama *</label><input name="name" class="form-control" value="<?= esc($v('name')) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" value="<?= esc($v('email')) ?>" required></div>
    <div class="col-md-6"><label class="form-label">No. HP</label><input name="phone" class="form-control" value="<?= esc($v('phone')) ?>"></div>
    <div class="col-md-6"><label class="form-label">Password <?= $u ? '<span class="text-secondary">(kosongkan jika tidak diubah)</span>' : '*' ?></label><input type="password" name="password" class="form-control" minlength="8" <?= $u ? '' : 'required' ?>></div>
    <div class="col-md-6"><label class="form-label">Role *</label><select name="role_id" class="form-select" <?= $self ? 'disabled' : '' ?>><?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>" <?= (string) $v('role_id', 4) === (string) $r['id'] ? 'selected' : '' ?>><?= role_label($r['role_name']) ?></option><?php endforeach ?></select><?php if ($self): ?><input type="hidden" name="role_id" value="<?= $u['role_id'] ?>"><?php endif ?></div>
    <div class="col-md-6"><label class="form-label">Status *</label><select name="status" class="form-select" <?= $self ? 'disabled' : '' ?>><option value="active" <?= $v('status', 'active') === 'active' ? 'selected' : '' ?>>Aktif</option><option value="inactive" <?= $v('status') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option></select><?php if ($self): ?><input type="hidden" name="status" value="active"><?php endif ?></div>
  </div>
  <div class="card-footer bg-white d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button><a href="<?= base_url('admin/users') ?>" class="btn btn-light border">Batal</a></div>
</form>
<?= $this->endSection() ?>
