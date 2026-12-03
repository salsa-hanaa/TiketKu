<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap gap-2 align-items-center mb-3">
  <?= status_badge($event['status']) ?>
  <span class="text-secondary small"><i class="bi bi-calendar3"></i> <?= tgl_indo($event['event_date'], true) ?> · <?= substr($event['start_time'], 0, 5) ?> · <?= esc($event['venue']) ?></span>
  <div class="ms-auto d-flex flex-wrap gap-2">
    <a href="<?= base_url('events/' . $event['slug']) ?>" target="_blank" class="btn btn-sm btn-light border"><i class="bi bi-box-arrow-up-right"></i> Lihat</a>
    <a href="<?= base_url('admin/events/' . $event['id'] . '/edit') ?>" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i> Ubah</a>
    <?php if (has_role('admin') && $event['status'] === 'pending'): ?>
      <form method="post" action="<?= base_url('admin/events/' . $event['id'] . '/status') ?>"><?= csrf_field() ?><input type="hidden" name="status" value="published"><button class="btn btn-sm btn-success"><i class="bi bi-check2"></i> Setujui & Publikasikan</button></form>
      <form method="post" action="<?= base_url('admin/events/' . $event['id'] . '/status') ?>"><?= csrf_field() ?><input type="hidden" name="status" value="draft"><button class="btn btn-sm btn-outline-danger">Tolak</button></form>
    <?php elseif (in_array($event['status'], ['draft'], true)): ?>
      <form method="post" action="<?= base_url('admin/events/' . $event['id'] . '/status') ?>"><?= csrf_field() ?><input type="hidden" name="status" value="published"><button class="btn btn-sm btn-success"><i class="bi bi-send"></i> <?= has_role('admin') || ! config('Tiketin')->requireEventApproval ? 'Publikasikan' : 'Ajukan Publikasi' ?></button></form>
    <?php elseif ($event['status'] === 'published'): ?>
      <form method="post" action="<?= base_url('admin/events/' . $event['id'] . '/status') ?>" data-confirm="Arsipkan acara? Acara tidak tampil lagi ke publik."><?= csrf_field() ?><input type="hidden" name="status" value="archived"><button class="btn btn-sm btn-outline-secondary"><i class="bi bi-archive"></i> Arsipkan</button></form>
    <?php endif ?>
    <form method="post" action="<?= base_url('admin/events/' . $event['id']) ?>" data-confirm="Hapus acara ini? Jika sudah ada transaksi, acara akan diarsipkan."><?= csrf_field() ?><input type="hidden" name="_method" value="DELETE"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center"><span><i class="bi bi-ticket-perforated"></i> Kategori Tiket</span><a href="<?= base_url('admin/events/' . $event['id'] . '/tickets/new') ?>" class="btn btn-sm btn-accent"><i class="bi bi-plus-lg"></i> Tambah Kategori</a></div>
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Kategori</th><th class="text-end">Harga</th><th class="text-center">Kuota</th><th class="text-center">Terjual</th><th class="text-center">Reservasi</th><th class="text-center">Sisa</th><th>Periode Jual</th><th>Status</th><th></th></tr></thead>
    <tbody><?php foreach ($tickets as $t): ?>
      <tr>
        <td class="fw-semibold"><?= esc($t['ticket_name']) ?><div class="small text-secondary">maks <?= $t['max_per_order'] ?>/pesanan</div></td>
        <td class="text-end"><?= rupiah($t['price']) ?></td>
        <td class="text-center"><?= $t['quota'] ?></td><td class="text-center text-success fw-semibold"><?= $t['sold_qty'] ?></td><td class="text-center text-warning"><?= $t['reserved_qty'] ?></td><td class="text-center"><?= $t['available'] ?></td>
        <td class="small"><?= tgl_jam($t['sale_start']) ?><br>s/d <?= tgl_jam($t['sale_end']) ?></td>
        <td><?= status_badge($t['status']) ?> <?= $t['status'] === 'active' ? status_badge($t['state']) : '' ?></td>
        <td class="text-end text-nowrap">
          <a href="<?= base_url('admin/tickets/' . $t['id'] . '/edit') ?>" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
          <form method="post" action="<?= base_url('admin/tickets/' . $t['id'] . '/toggle') ?>" class="d-inline"><?= csrf_field() ?><button class="btn btn-sm btn-light border" title="Aktif/nonaktif"><i class="bi bi-power"></i></button></form>
          <form method="post" action="<?= base_url('admin/tickets/' . $t['id']) ?>" class="d-inline" data-confirm="Hapus kategori tiket?"><?= csrf_field() ?><input type="hidden" name="_method" value="DELETE"><button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button></form>
        </td>
      </tr>
    <?php endforeach ?>
    <?php if (! $tickets): ?><tr><td colspan="9" class="text-center text-secondary py-4">Belum ada kategori tiket.</td></tr><?php endif ?></tbody>
  </table></div>
</div>

<div class="row g-4">
  <div class="col-lg-6"><div class="card h-100"><div class="card-header"><i class="bi bi-person-badge"></i> Petugas Check-in</div><div class="card-body">
    <form method="post" action="<?= base_url('admin/events/' . $event['id'] . '/officers') ?>" class="d-flex gap-2 mb-3"><?= csrf_field() ?>
      <select name="officer_id" class="form-select" required><option value="">- pilih petugas -</option><?php foreach ($allOfficers as $o): ?><option value="<?= $o['id'] ?>"><?= esc($o['name']) ?> (<?= esc($o['email']) ?>)</option><?php endforeach ?></select>
      <button class="btn btn-primary text-nowrap">Tugaskan</button></form>
    <ul class="list-group">
      <?php foreach ($officers as $o): ?><li class="list-group-item d-flex justify-content-between align-items-center"><span><?= esc($o['name']) ?> <span class="small text-secondary"><?= esc($o['email']) ?></span></span>
        <form method="post" action="<?= base_url('admin/events/' . $event['id'] . '/officers/' . $o['officer_id']) ?>"><?= csrf_field() ?><input type="hidden" name="_method" value="DELETE"><button class="btn btn-sm btn-link text-danger">Lepas</button></form></li><?php endforeach ?>
      <?php if (! $officers): ?><li class="list-group-item small text-secondary">Belum ada petugas.</li><?php endif ?>
    </ul>
  </div></div></div>
  <div class="col-lg-6"><div class="card h-100"><div class="card-header">Pintasan</div><div class="list-group list-group-flush">
    <a class="list-group-item list-group-item-action" href="<?= base_url('admin/bookings?event_id=' . $event['id']) ?>"><i class="bi bi-cart-check"></i> Pemesanan acara ini</a>
    <a class="list-group-item list-group-item-action" href="<?= base_url('admin/etickets?event_id=' . $event['id']) ?>"><i class="bi bi-people"></i> Daftar peserta (e-ticket)</a>
    <a class="list-group-item list-group-item-action" href="<?= base_url('admin/checkin/' . $event['id']) ?>"><i class="bi bi-qr-code-scan"></i> Scan check-in</a>
    <a class="list-group-item list-group-item-action" href="<?= base_url('admin/checkin/' . $event['id'] . '/attendance') ?>"><i class="bi bi-clipboard-check"></i> Rekap kehadiran</a>
    <a class="list-group-item list-group-item-action" href="<?= base_url('admin/reports?type=categories&event_id=' . $event['id']) ?>"><i class="bi bi-bar-chart"></i> Laporan penjualan per kategori</a>
  </div></div></div>
</div>
<?= $this->endSection() ?>
