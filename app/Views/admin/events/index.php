<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
  <div class="d-flex flex-wrap gap-1">
    <?php foreach (['' => 'Semua', 'published' => 'Published', 'pending' => 'Menunggu', 'draft' => 'Draft', 'archived' => 'Arsip', 'cancelled' => 'Batal', 'deleted' => 'Terhapus'] as $k => $l): ?>
      <a href="?status=<?= $k ?>" class="btn btn-sm <?= $status === $k ? 'btn-primary' : 'btn-light border' ?>"><?= $l ?></a>
    <?php endforeach ?>
  </div>
  <a href="<?= base_url('admin/events/new') ?>" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Tambah Acara</a>
</div>
<div class="card"><div class="card-body table-responsive">
  <table class="table align-middle datatable">
    <thead><tr><th>Acara</th><th>Tanggal</th><th>Kategori</th><?php if (has_role('admin')): ?><th>Organizer</th><?php endif ?><th>Terjual</th><th>Status</th><th></th></tr></thead>
    <tbody><?php foreach ($events as $e): ?>
      <tr>
        <td><div class="d-flex gap-2 align-items-center"><img src="<?= poster_url($e['poster']) ?>" width="64" height="36" style="object-fit:cover" class="rounded"><div><div class="fw-semibold"><?= esc($e['event_name']) ?></div><div class="small text-secondary"><?= esc($e['venue']) ?>, <?= esc($e['city']) ?></div></div></div></td>
        <td data-order="<?= $e['event_date'] ?>" class="small"><?= tgl_indo($e['event_date']) ?></td>
        <td class="small"><?= esc($e['category_name']) ?></td>
        <?php if (has_role('admin')): ?><td class="small"><?= esc($e['organizer_name']) ?></td><?php endif ?>
        <td><?= (int) $e['sold_total'] ?></td>
        <td><?= $e['deleted_at'] ? '<span class="badge text-bg-danger">Terhapus</span>' : status_badge($e['status']) ?></td>
        <td class="text-end text-nowrap">
          <?php if ($e['deleted_at']): ?>
            <form method="post" action="<?= base_url('admin/events/' . $e['id'] . '/restore') ?>" class="d-inline"><?= csrf_field() ?><button class="btn btn-sm btn-light border">Pulihkan</button></form>
          <?php else: ?>
            <a href="<?= base_url('admin/events/' . $e['id']) ?>" class="btn btn-sm btn-light border" title="Detail"><i class="bi bi-eye"></i></a>
            <a href="<?= base_url('admin/events/' . $e['id'] . '/edit') ?>" class="btn btn-sm btn-light border" title="Ubah"><i class="bi bi-pencil"></i></a>
          <?php endif ?>
        </td>
      </tr>
    <?php endforeach ?></tbody>
  </table>
</div></div>
<?= $this->endSection() ?>
