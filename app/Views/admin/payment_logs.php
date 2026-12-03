<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card"><div class="card-body table-responsive"><table class="table align-middle datatable small">
  <thead><tr><th>Waktu</th><th>Event ID</th><th>Referensi</th><th>Signature</th><th>Hasil</th><th>Payload</th></tr></thead>
  <tbody><?php foreach ($logs as $l): ?>
    <tr><td data-order="<?= $l['processed_at'] ?>"><?= tgl_jam($l['processed_at']) ?></td><td class="font-monospace"><?= esc($l['gateway_event_id']) ?></td><td><?= esc($l['payment_reference']) ?></td>
      <td><?= $l['signature_valid'] ? '<span class="badge text-bg-success">Valid</span>' : '<span class="badge text-bg-danger">Invalid</span>' ?></td><td><?= esc($l['result']) ?></td>
      <td><code class="d-inline-block text-truncate" style="max-width:280px"><?= esc($l['payload']) ?></code></td></tr>
  <?php endforeach ?></tbody></table></div></div>
<?= $this->endSection() ?>
