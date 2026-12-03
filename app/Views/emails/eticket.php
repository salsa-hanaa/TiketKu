<div style="font-family:Arial,sans-serif;max-width:560px;margin:auto;color:#0F172A">
  <div style="background:#123B72;color:#fff;padding:18px 22px;border-radius:12px 12px 0 0"><b style="font-size:20px;letter-spacing:2px">TiketKu<span style="color:#F59E0B">.</span></b></div>
  <div style="border:1px solid #E2E8F0;border-top:0;padding:22px;border-radius:0 0 12px 12px">
    <p>Halo <b><?= esc($booking['customer_name']) ?></b>,</p>
    <p>Pembayaran untuk booking <b><?= esc($booking['booking_code']) ?></b> telah kami terima. Berikut e-ticket Anda untuk <b><?= esc($booking['event_name']) ?></b> (<?= tgl_indo($booking['event_date'], true) ?>, <?= substr($booking['start_time'], 0, 5) ?> WIB, <?= esc($booking['venue']) ?>).</p>
    <ul><?php foreach ($tickets as $t): ?><li><?= esc($t['ticket_code']) ?> — <?= esc($t['attendee_name']) ?> (<?= esc($t['ticket_name']) ?>)</li><?php endforeach ?></ul>
    <p>File PDF e-ticket terlampir. Anda juga dapat membukanya di menu <a href="<?= base_url('customer/tickets') ?>">Tiket Saya</a>.</p>
    <p style="color:#64748B;font-size:12px">Tunjukkan QR Code kepada petugas saat check-in. Satu tiket hanya dapat digunakan satu kali.</p>
  </div>
</div>
