<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Konfigurasi bisnis TiketKu. Semua nilai dapat dioverride dari .env
 * dengan prefix "tiketin." (contoh: tiketin.adminFee = 5000).
 */
class Tiketin extends BaseConfig
{
    public string $appName = 'TiketKu';

    /** Biaya admin per booking (Rupiah). */
    public int $adminFee = 5000;

    /** Batas waktu pembayaran sejak booking dibuat (menit). */
    public int $paymentTimeoutMinutes = 15;

    /** Jika true, event dari organizer harus disetujui admin sebelum tayang. */
    public bool $requireEventApproval = true;

    /** Driver payment gateway: 'sandbox'. */
    public string $paymentGateway = 'sandbox';

    /** Secret HMAC untuk verifikasi webhook pembayaran. */
    public string $webhookSecret = 'change-me';

    public string $mailFrom = 'no-reply@tiketin.test';

    /** Metode pembayaran yang tersedia (kode => label). */
    public array $paymentMethods = [
        'va_bca'     => 'Virtual Account BCA',
        'va_bni'     => 'Virtual Account BNI',
        'va_mandiri' => 'Virtual Account Mandiri',
        'qris'       => 'QRIS',
        'ewallet'    => 'E-Wallet (GoPay/OVO/DANA)',
        'transfer'   => 'Transfer Bank (konfirmasi manual)',
    ];

    /** Ukuran maksimum poster (KB). */
    public int $posterMaxSize = 2048;
}
