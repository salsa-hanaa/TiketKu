<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card"><div class="card-body table-responsive"><table class="table align-middle datatable small">
  <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aktivitas</th><th>Keterangan</th><th>IP</th></tr></thead>
  <tbody><?php foreach ($logs as $l): ?><tr><td data-order="<?= $l['id'] ?>"><?= tgl_jam($l['created_at']) ?></td><td><?= esc($l['name'] ?? 'Sistem') ?></td><td><code><?= esc($l['activity']) ?></code></td><td><?= esc($l['description']) ?></td><td><?= esc($l['ip_address']) ?></td></tr><?php endforeach ?></tbody>
</table></div></div>
<?= $this->endSection() ?>
