<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-4">
    <form method="post" action="<?= base_url($edit ? 'admin/categories/' . $edit['id'] : 'admin/categories') ?>" class="card"><?= csrf_field() ?>
      <?php if ($edit): ?><input type="hidden" name="_method" value="PUT"><?php endif ?>
      <div class="card-header"><?= $edit ? 'Ubah Kategori' : 'Tambah Kategori' ?></div>
      <div class="card-body">
        <div class="mb-3"><label class="form-label">Nama kategori *</label><input name="category_name" class="form-control" value="<?= esc(old('category_name', $edit['category_name'] ?? '')) ?>" required></div>
        <div class="mb-3"><label class="form-label">Ikon <a href="https://icons.getbootstrap.com" target="_blank" class="small">(Bootstrap Icons)</a></label><input name="icon" class="form-control" placeholder="bi-music-note" value="<?= esc(old('icon', $edit['icon'] ?? '')) ?>"></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3"><?= esc(old('description', $edit['description'] ?? '')) ?></textarea></div>
        <button class="btn btn-primary">Simpan</button> <?php if ($edit): ?><a href="<?= base_url('admin/categories') ?>" class="btn btn-light border">Batal</a><?php endif ?>
      </div></form>
  </div>
  <div class="col-lg-8"><div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Kategori</th><th>Deskripsi</th><th class="text-center">Acara</th><th></th></tr></thead>
    <tbody><?php foreach ($categories as $c): ?>
      <tr><td class="fw-semibold"><i class="bi <?= esc($c['icon']) ?> text-accent"></i> <?= esc($c['category_name']) ?></td><td class="small text-secondary"><?= esc($c['description']) ?></td><td class="text-center"><?= $c['total'] ?></td>
        <td class="text-end text-nowrap"><a href="?edit=<?= $c['id'] ?>" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
          <form class="d-inline" method="post" action="<?= base_url('admin/categories/' . $c['id']) ?>" data-confirm="Hapus kategori?"><?= csrf_field() ?><input type="hidden" name="_method" value="DELETE"><button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button></form></td></tr>
    <?php endforeach ?></tbody></table></div></div></div>
</div>
<?= $this->endSection() ?>
