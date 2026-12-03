<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/** Transaksi contoh dibuat lewat Service Layer agar konsisten dengan aturan bisnis. */
class DemoTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $booking = service('bookingService');
        $payment = service('paymentService');

        $andi = ['name' => 'Andi Pratama', 'email' => 'customer@tiketin.test', 'phone' => '081200000005'];
        $siti = ['name' => 'Siti Rahma', 'email' => 'siti@tiketin.test', 'phone' => '081200000006'];

        // Booking lunas (Andi): 2 VIP konser
        $b1 = $booking->create(5, 1, [3 => 2], $andi, [3 => [['name' => 'Andi Pratama'], ['name' => 'Rina Lestari', 'email' => 'rina@example.com']]]);
        $p1 = $payment->create($b1, 'va_bca');
        $payment->simulate($p1, 'paid');

        // Booking lunas (Siti): workshop + konser regular
        $b2 = $booking->create(6, 2, [4 => 1], $siti);
        $payment->simulate($payment->create($b2, 'qris'), 'paid');
        $b3 = $booking->create(6, 1, [2 => 3], $siti);
        $payment->simulate($payment->create($b3, 'ewallet'), 'paid');

        // Booking pending (Andi) menunggu pembayaran
        $booking->create(5, 4, [8 => 2], $andi);

        // Mundurkan tanggal bayar agar grafik dashboard terisi
        $this->db->query("UPDATE bookings SET paid_at = DATE_SUB(paid_at, INTERVAL 3 DAY), created_at = DATE_SUB(created_at, INTERVAL 3 DAY) WHERE id = ?", [$b2['id']]);
        $this->db->query("UPDATE bookings SET paid_at = DATE_SUB(paid_at, INTERVAL 1 DAY), created_at = DATE_SUB(created_at, INTERVAL 1 DAY) WHERE id = ?", [$b3['id']]);
    }
}
