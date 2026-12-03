<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $t = $ticket ?? []; $v = static fn ($k, $d = '') => old($k, $t[$k] ?? $d); $dt = static fn ($x) => $x ? date('Y-m-d\TH:i', strtotime($x)) : ''; ?>
<div class="mb-3 text-secondary">Acara: <b><?= esc($event['event_name']) ?></b> · <?= tgl_indo($event['event_date']) ?> <?= substr($event['start_time'], 0, 5) ?></div>
<form method="post" action="<?= base_url($ticket ? 'admin/tickets/' . $ticket['id'] : 'admin/events/' . $event['id'] . '/tickets') ?>" class="card" style="max-width:820px">
  <?= csrf_field() ?><?php if ($ticket): ?><input type="hidden" name="_method" value="PUT"><?php endif ?>
  <div class="card-body row g-3">
    <div class="col-md-6"><label class="form-label">Nama kategori *</label><input name="ticket_name" class="form-control" value="<?= esc($v('ticket_name')) ?>" placeholder="Early Bird / Regular / VIP" required></div>
    <div class="col-md-6"><label class="form-label">Keterangan</label><input name="description" class="form-control" value="<?= esc($v('description')) ?>" maxlength="255"></div>
    <div class="col-md-4"><label class="form-label">Harga (Rp) *</label><input type="number" name="price" min="0" step="500" class="form-control" value="<?= esc($v('price', 0)) ?>" required><div class="form-text">Isi 0 untuk tiket gratis.</div></div>
    <div class="col-md-4"><label class="form-label">Kuota *</label><input type="number" name="quota" min="1" class="form-control" value="<?= esc($v('quota', 100)) ?>" required><?php if ($ticket): ?><div class="form-text">Terjual <?= $ticket['sold_qty'] ?>, direservasi <?= $ticket['reserved_qty'] ?></div><?php endif ?></div>
    <div class="col-md-4"><label class="form-label">Maks. per pesanan *</label><input type="number" name="max_per_order" min="1" max="50" class="form-control" value="<?= esc($v('max_per_order', 5)) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Mulai penjualan *</label><input type="datetime-local" name="sale_start" class="form-control" value="<?= esc(old('sale_start') ?: $dt($t['sale_start'] ?? date('Y-m-d H:i'))) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Akhir penjualan *</label><input type="datetime-local" name="sale_end" class="form-control" value="<?= esc(old('sale_end') ?: $dt($t['sale_end'] ?? date('Y-m-d H:i', strtotime($event['event_date'] . ' ' . $event['start_time']) - 3600))) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active" <?= $v('status', 'active') === 'active' ? 'selected' : '' ?>>Aktif</option><option value="inactive" <?= $v('status') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option></select></div>
  </div>
  <div class="card-footer bg-white d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button><a href="<?= base_url('admin/events/' . $event['id']) ?>" class="btn btn-light border">Batal</a></div>
</form>
<?= $this->endSection() ?>
