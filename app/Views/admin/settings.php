<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card" style="max-width:820px"><div class="card-header">Konfigurasi Aplikasi</div><div class="card-body">
  <p class="small text-secondary">Nilai di bawah dibaca dari <code>app/Config/Tiketin.php</code> dan dapat diubah lewat file <code>.env</code> (prefix <code>tiketin.</code>) tanpa mengubah kode.</p>
  <table class="table">
    <tr><th>Nama aplikasi</th><td><?= esc($config->appName) ?></td><td><code>tiketin.appName</code></td></tr>
    <tr><th>Biaya admin per booking</th><td><?= rupiah($config->adminFee) ?></td><td><code>tiketin.adminFee</code></td></tr>
    <tr><th>Batas waktu pembayaran</th><td><?= $config->paymentTimeoutMinutes ?> menit</td><td><code>tiketin.paymentTimeoutMinutes</code></td></tr>
    <tr><th>Persetujuan event organizer</th><td><?= $config->requireEventApproval ? 'Aktif' : 'Nonaktif' ?></td><td><code>tiketin.requireEventApproval</code></td></tr>
    <tr><th>Payment gateway</th><td><?= esc($config->paymentGateway) ?></td><td><code>tiketin.paymentGateway</code></td></tr>
    <tr><th>Webhook URL</th><td colspan="2"><code><?= base_url('webhooks/payment') ?></code></td></tr>
    <tr><th>Webhook secret</th><td><?= $config->webhookSecret === 'change-me' || str_starts_with($config->webhookSecret, 'ganti') ? '<span class="text-danger">Belum diganti!</span>' : '<span class="text-success">Sudah diatur</span>' ?></td><td><code>tiketin.webhookSecret</code></td></tr>
    <tr><th>Email SMTP</th><td><?= config('Email')->SMTPHost ? esc(config('Email')->SMTPHost) : '<span class="text-warning">Belum dikonfigurasi</span>' ?></td><td><code>email.SMTPHost</code></td></tr>
    <tr><th>Environment</th><td><?= ENVIRONMENT ?></td><td><code>CI_ENVIRONMENT</code></td></tr>
  </table>
</div></div>
<?= $this->endSection() ?>
