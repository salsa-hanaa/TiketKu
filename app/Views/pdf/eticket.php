<!doctype html>
<html><head><meta charset="utf-8"><style>
  @page { margin: 28px; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #0F172A; }
  .ticket { border: 1px solid #CBD5E1; border-radius: 12px; margin-bottom: 18px; page-break-inside: avoid; }
  .head { background: #123B72; color: #fff; padding: 14px 18px; border-radius: 12px 12px 0 0; }
  .brand { font-size: 18px; font-weight: bold; letter-spacing: 2px; } .brand span { color: #F59E0B; }
  .cat { float: right; background: #F59E0B; color: #1f1300; padding: 4px 10px; border-radius: 10px; font-weight: bold; }
  .title { font-size: 16px; font-weight: bold; margin-top: 6px; }
  table.body { width: 100%; border-collapse: collapse; } table.body td { vertical-align: top; padding: 14px 18px; }
  .lbl { color: #64748B; font-size: 9px; text-transform: uppercase; letter-spacing: .5px; } .val { font-size: 12px; font-weight: bold; margin-bottom: 8px; }
  .qr { text-align: center; border-left: 2px dashed #CBD5E1; width: 200px; }
  .foot { border-top: 1px solid #E2E8F0; padding: 8px 18px; color: #64748B; font-size: 9px; }
  .status { display: inline-block; padding: 2px 8px; border-radius: 8px; color: #fff; background: #16A34A; font-size: 10px; }
  .status.used { background: #2563EB; } .status.cancelled { background: #DC2626; }
</style></head><body>
<?php foreach ($tickets as $t): ?>
<div class="ticket">
  <div class="head"><span class="cat"><?= esc($t['ticket_name']) ?></span><div class="brand">TiketKu<span>.</span> E-TICKET</div><div class="title"><?= esc($t['event_name']) ?></div></div>
  <table class="body"><tr>
    <td>
      <div class="lbl">Nama Peserta</div><div class="val"><?= esc($t['attendee_name']) ?></div>
      <table style="width:100%"><tr>
        <td style="padding:0;width:50%"><div class="lbl">Nomor Tiket</div><div class="val"><?= esc($t['ticket_code']) ?></div></td>
        <td style="padding:0"><div class="lbl">Nomor Booking</div><div class="val"><?= esc($t['booking_code']) ?></div></td></tr><tr>
        <td style="padding:0"><div class="lbl">Tanggal</div><div class="val"><?= tgl_indo($t['event_date'], true) ?></div></td>
        <td style="padding:0"><div class="lbl">Waktu</div><div class="val"><?= substr($t['start_time'], 0, 5) ?><?= $t['end_time'] ? ' - ' . substr($t['end_time'], 0, 5) : '' ?> WIB</div></td></tr></table>
      <div class="lbl">Lokasi</div><div class="val"><?= esc($t['venue']) ?><br><span style="font-weight:normal;font-size:10px"><?= esc($t['address']) ?></span></div>
      <div class="lbl">Status Validasi</div><span class="status <?= esc($t['status']) ?>"><?= strtoupper(esc($t['status'])) ?></span>
    </td>
    <td class="qr"><img src="<?= $t['qr'] ?>" style="width:170px;height:170px"><div style="font-size:9px;color:#64748B;margin-top:4px">Pindai saat check-in</div></td>
  </tr></table>
  <div class="foot">1 tiket berlaku untuk 1 peserta dan 1 kali check-in. Jangan bagikan QR Code ini. Diterbitkan <?= tgl_jam($t['issued_at']) ?>.</div>
</div>
<?php endforeach ?>
</body></html>
