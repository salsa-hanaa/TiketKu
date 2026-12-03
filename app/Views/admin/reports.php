<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $qs = http_build_query(['type' => $type] + $filters); ?>
<form class="card card-body mb-3" method="get"><div class="row g-2 align-items-end">
  <div class="col-md-3"><label class="form-label">Jenis laporan</label><select name="type" class="form-select"><?php foreach ($types as $k => $l): ?><option value="<?= $k ?>" <?= $type === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
  <div class="col-md-3"><label class="form-label">Acara</label><select name="event_id" class="form-select"><option value="">Semua acara</option><?php foreach ($events as $e): ?><option value="<?= $e['id'] ?>" <?= (string) $filters['event_id'] === (string) $e['id'] ? 'selected' : '' ?>><?= esc($e['event_name']) ?></option><?php endforeach ?></select></div>
  <div class="col-6 col-md-2"><label class="form-label">Dari</label><input type="date" name="date_from" class="form-control" value="<?= esc($filters['date_from']) ?>"></div>
  <div class="col-6 col-md-2"><label class="form-label">Sampai</label><input type="date" name="date_to" class="form-control" value="<?= esc($filters['date_to']) ?>"></div>
  <div class="col-md-2 d-grid"><button class="btn btn-primary"><i class="bi bi-funnel"></i> Tampilkan</button></div>
</div></form>
<div class="card">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2"><span><?= esc($report['title']) ?> <span class="badge text-bg-light border"><?= count($report['rows']) ?> baris</span></span>
    <div class="d-flex gap-2"><a href="<?= base_url('admin/reports/export/pdf?' . $qs) ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a><a href="<?= base_url('admin/reports/export/excel?' . $qs) ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-file-earmark-excel"></i> Excel</a></div></div>
  <div class="card-body table-responsive"><table class="table table-sm align-middle datatable">
    <thead><tr><?php foreach ($report['columns'] as $c): ?><th><?= esc($c) ?></th><?php endforeach ?></tr></thead>
    <tbody><?php foreach ($report['rows'] as $r): ?><tr><?php foreach (array_values($r) as $i => $v): ?><td <?= in_array($i, $report['money'], true) ? 'class="text-end" data-order="' . $v . '"' : '' ?>><?= in_array($i, $report['money'], true) ? rupiah($v) : esc((string) $v) ?></td><?php endforeach ?></tr><?php endforeach ?></tbody>
    <?php if ($report['totals']): ?><tfoot><tr class="fw-bold table-light"><?php foreach (array_values($report['totals']) as $i => $v): ?><td <?= in_array($i, $report['money'], true) ? 'class="text-end"' : '' ?>><?= in_array($i, $report['money'], true) ? rupiah($v) : esc((string) $v) ?></td><?php endforeach ?></tr></tfoot><?php endif ?>
  </table></div>
</div>
<?= $this->endSection() ?>
