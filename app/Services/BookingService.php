<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\EventModel;
use App\Models\PaymentModel;
use App\Models\TicketCategoryModel;
use Config\Tiketin;
use RuntimeException;

/**
 * Logika pemesanan: perhitungan harga, reservasi stok atomik,
 * pembatalan & kedaluwarsa booking (PRD 4.4, 8.4, 11.1, 11.2).
 */
class BookingService
{
    protected $db;
    protected Tiketin $config;

    public function __construct()
    {
        $this->db     = db_connect();
        $this->config = config(Tiketin::class);
    }

    /**
     * Total = (Harga x Quantity) + Admin Fee - Discount  (PRD 11.1)
     *
     * @param list<array{price: float|int|string, quantity: int}> $lines
     */
    public function calculate(array $lines, ?float $adminFee = null, float $discount = 0): array
    {
        $subtotal = 0.0;
        foreach ($lines as $l) {
            $subtotal += (float) $l['price'] * (int) $l['quantity'];
        }
        $adminFee ??= (float) $this->config->adminFee;
        $total = max(0, $subtotal + $adminFee - $discount);

        return ['subtotal' => $subtotal, 'admin_fee' => $adminFee, 'discount' => $discount, 'total' => $total];
    }

    /**
     * Validasi pilihan tiket customer tanpa mengubah stok (untuk halaman checkout).
     *
     * @param array<int,int> $quantities ticket_category_id => qty
     * @return array{event: array, lines: list<array>, summary: array}
     */
    public function prepare(int $eventId, array $quantities): array
    {
        $event = model(EventModel::class)->find($eventId);
        if (! $event || $event['status'] !== 'published') {
            throw new RuntimeException('Acara tidak tersedia.');
        }
        if ($event['event_date'] < date('Y-m-d')) {
            throw new RuntimeException('Acara sudah berlangsung.');
        }

        $quantities = array_filter(array_map('intval', $quantities), static fn ($q) => $q > 0);
        if ($quantities === []) {
            throw new RuntimeException('Pilih minimal 1 tiket.');
        }

        $tcModel = model(TicketCategoryModel::class);
        $lines   = [];
        foreach ($quantities as $catId => $qty) {
            $t = $tcModel->where('event_id', $eventId)->find((int) $catId);
            if (! $t) {
                throw new RuntimeException('Kategori tiket tidak valid.');
            }
            $state = TicketCategoryModel::saleState($t);
            if ($state !== 'onsale') {
                $msg = ['inactive' => 'tidak aktif', 'upcoming' => 'belum dibuka', 'ended' => 'sudah ditutup', 'soldout' => 'sudah habis'][$state];
                throw new RuntimeException("Penjualan tiket {$t['ticket_name']} {$msg}.");
            }
            if ($qty > (int) $t['max_per_order']) {
                throw new RuntimeException("Maksimal {$t['max_per_order']} tiket {$t['ticket_name']} per pesanan.");
            }
            if ($qty > TicketCategoryModel::available($t)) {
                throw new RuntimeException("Sisa tiket {$t['ticket_name']} tidak mencukupi.");
            }
            $lines[] = [
                'ticket_category_id' => (int) $t['id'],
                'ticket_name'        => $t['ticket_name'],
                'price'              => (float) $t['price'],
                'quantity'           => $qty,
                'subtotal'           => (float) $t['price'] * $qty,
            ];
        }

        return ['event' => $event, 'lines' => $lines, 'summary' => $this->calculate($lines)];
    }

    /**
     * Membuat booking + reservasi stok secara atomik (mencegah overselling).
     *
     * @param array<int,int>                 $quantities ticket_category_id => qty
     * @param array{name:string,email:string,phone?:string} $customer
     * @param array<int, list<array{name:string,email?:string}>> $attendees per kategori
     */
    public function create(int $userId, int $eventId, array $quantities, array $customer, array $attendees = []): array
    {
        $prep = $this->prepare($eventId, $quantities);

        $this->db->transBegin();
        try {
            // 1. Reservasi stok: UPDATE bersyarat = atomik walau ada request bersamaan
            foreach ($prep['lines'] as $line) {
                $this->db->query(
                    'UPDATE ticket_categories SET reserved_qty = reserved_qty + ?, updated_at = ?
                     WHERE id = ? AND status = \'active\' AND deleted_at IS NULL
                       AND (quota - reserved_qty - sold_qty) >= ?',
                    [$line['quantity'], date('Y-m-d H:i:s'), $line['ticket_category_id'], $line['quantity']]
                );
                if ($this->db->affectedRows() !== 1) {
                    throw new RuntimeException("Maaf, tiket {$line['ticket_name']} baru saja habis / tidak mencukupi.");
                }
            }

            // 2. Simpan booking
            $now     = time();
            $booking = [
                'booking_code'   => $this->generateCode(),
                'user_id'        => $userId,
                'event_id'       => $eventId,
                'customer_name'  => $customer['name'],
                'customer_email' => strtolower($customer['email']),
                'customer_phone' => $customer['phone'] ?? null,
                'booking_date'   => date('Y-m-d H:i:s', $now),
                'subtotal'       => $prep['summary']['subtotal'],
                'admin_fee'      => $prep['summary']['admin_fee'],
                'discount'       => $prep['summary']['discount'],
                'total_amount'   => $prep['summary']['total'],
                'status'         => 'pending',
                'expired_at'     => date('Y-m-d H:i:s', $now + $this->config->paymentTimeoutMinutes * 60),
            ];
            $bookingModel = model(BookingModel::class);
            $bookingId    = $bookingModel->insert($booking, true);
            if (! $bookingId) {
                throw new RuntimeException('Gagal menyimpan booking.');
            }

            // 3. Simpan item dengan snapshot harga
            $itemModel = model(BookingItemModel::class);
            foreach ($prep['lines'] as $line) {
                $list = array_values(array_filter(
                    $attendees[$line['ticket_category_id']] ?? [],
                    static fn ($a) => trim($a['name'] ?? '') !== ''
                ));
                $itemModel->insert([
                    'booking_id'         => $bookingId,
                    'ticket_category_id' => $line['ticket_category_id'],
                    'ticket_name'        => $line['ticket_name'],
                    'quantity'           => $line['quantity'],
                    'unit_price'         => $line['price'],
                    'subtotal'           => $line['subtotal'],
                    'attendees'          => json_encode(array_slice($list, 0, $line['quantity'])),
                ]);
            }

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Transaksi database gagal.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e instanceof RuntimeException ? $e : new RuntimeException('Gagal membuat booking: ' . $e->getMessage(), 0, $e);
        }

        log_activity('booking.create', "Booking {$booking['booking_code']} dibuat (" . rupiah($booking['total_amount']) . ')', $userId);

        return $bookingModel->find($bookingId);
    }

    /**
     * Ubah booking pending menjadi expired/cancelled dan kembalikan stok reservasi.
     * Aman dipanggil berulang (hanya berjalan bila status masih pending).
     */
    public function release(int $bookingId, string $newStatus = 'expired'): bool
    {
        if (! in_array($newStatus, ['expired', 'cancelled'], true)) {
            throw new RuntimeException('Status tidak valid.');
        }

        $this->db->transBegin();
        try {
            $this->db->query(
                'UPDATE bookings SET status = ?, updated_at = ? WHERE id = ? AND status = \'pending\'',
                [$newStatus, date('Y-m-d H:i:s'), $bookingId]
            );
            if ($this->db->affectedRows() !== 1) {
                $this->db->transRollback();
                return false; // sudah diproses / bukan pending
            }

            $items = model(BookingItemModel::class)->where('booking_id', $bookingId)->findAll();
            foreach ($items as $it) {
                $this->db->query(
                    'UPDATE ticket_categories SET reserved_qty = GREATEST(reserved_qty - ?, 0), updated_at = ? WHERE id = ?',
                    [(int) $it['quantity'], date('Y-m-d H:i:s'), $it['ticket_category_id']]
                );
            }
            model(PaymentModel::class)->where('booking_id', $bookingId)->where('payment_status', 'pending')
                ->set(['payment_status' => $newStatus === 'expired' ? 'expired' : 'failed'])->update();

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }

        return true;
    }

    /** Batalkan semua booking pending yang melewati batas waktu (FR-034). */
    public function expireOverdue(): int
    {
        $ids = model(BookingModel::class)->select('id')->where('status', 'pending')
            ->where('expired_at <', date('Y-m-d H:i:s'))->findColumn('id') ?? [];
        $n = 0;
        foreach ($ids as $id) {
            if ($this->release((int) $id, 'expired')) {
                $n++;
            }
        }
        if ($n > 0) {
            log_activity('booking.expire', "{$n} booking kedaluwarsa, stok dikembalikan", null);
        }
        return $n;
    }

    /** Nomor booking unik, contoh: TKT-261203-7KQ2MX */
    public function generateCode(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $rand = '';
            for ($i = 0; $i < 6; $i++) {
                $rand .= $chars[random_int(0, strlen($chars) - 1)];
            }
            $code = 'TKT-' . date('ymd') . '-' . $rand;
        } while (model(BookingModel::class)->where('booking_code', $code)->countAllResults() > 0);

        return $code;
    }
}
