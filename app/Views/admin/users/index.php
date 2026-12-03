<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
  <div class="d-flex flex-wrap gap-1"><a href="?" class="btn btn-sm <?= $role === '' ? 'btn-primary' : 'btn-light border' ?>">Semua</a>
    <?php foreach ($roles as $r): ?><a href="?role=<?= $r['role_name'] ?>" class="btn btn-sm <?= $role === $r['role_name'] ? 'btn-primary' : 'btn-light border' ?>"><?= role_label($r['role_name']) ?></a><?php endforeach ?></div>
  <a href="<?= base_url('admin/users/new') ?>" class="btn btn-accent"><i class="bi bi-person-plus"></i> Tambah Pengguna</a>
</div>
<div class="card"><div class="card-body table-responsive"><table class="table align-middle datatable">
  <thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Role</th><th>Status</th><th>Login Terakhir</th><th></th></tr></thead>
  <tbody><?php foreach ($users as $u): ?>
    <tr><td class="fw-semibold"><?= esc($u['name']) ?></td><td><?= esc($u['email']) ?></td><td class="small"><?= esc($u['phone']) ?></td><td><span class="badge text-bg-light border"><?= role_label($u['role_name']) ?></span></td><td><?= status_badge($u['status']) ?></td><td class="small"><?= tgl_jam($u['last_login_at']) ?></td>
      <td class="text-end text-nowrap">
        <a href="<?= base_url('admin/users/' . $u['id'] . '/edit') ?>" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
        <?php if ((int) $u['id'] !== current_user()['id']): ?>
          <form class="d-inline" method="post" action="<?= base_url('admin/users/' . $u['id'] . '/toggle') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-light border" title="<?= $u['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>"><i class="bi <?= $u['status'] === 'active' ? 'bi-toggle-on text-success' : 'bi-toggle-off' ?>"></i></button></form>
          <form class="d-inline" method="post" action="<?= base_url('admin/users/' . $u['id']) ?>" data-confirm="Hapus pengguna <?= esc($u['name']) ?>?"><?= csrf_field() ?><input type="hidden" name="_method" value="DELETE"><button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button></form>
        <?php endif ?>
      </td></tr>
  <?php endforeach ?></tbody></table></div></div>
<?= $this->endSection() ?>
