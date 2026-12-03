<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\PaymentLogModel;
use App\Models\PaymentModel;
use Config\Tiketin;
use RuntimeException;

/**
 * Pembayaran, callback gateway, verifikasi manual & refund (PRD 4.5, 11.5).
 *
 * Gateway bawaan adalah "sandbox": format notifikasi JSON
 *   {"event_id":"evt_..","reference":"PAY-..","status":"paid|failed|expired","amount":505000}
 * dengan header X-Signature = HMAC-SHA256(raw_body, tiketin.webhookSecret).
 * Untuk gateway riil (Midtrans/Xendit, dll.) cukup sesuaikan createCharge() & parseNotification().
 */
class PaymentService
{
    protected $db;
    protected Tiketin $config;

    public function __construct()
    {
        $this->db     = db_connect();
        $this->config = config(Tiketin::class);
    }

    /** Buat percobaan pembayaran baru untuk booking pending (FR-037). */
    public function create(array $booking, string $method): array
    {
        if (! array_key_exists($method, $this->config->paymentMethods)) {
            throw new RuntimeException('Metode pembayaran tidak valid.');
        }
        if ($booking['status'] !== 'pending') {
            throw new RuntimeException('Booking tidak dalam status menunggu pembayaran.');
        }
        if (strtotime($booking['expired_at']) <= time()) {
            service('bookingService')->release((int) $booking['id'], 'expired');
            throw new RuntimeException('Batas waktu pembayaran sudah lewat. Booking kedaluwarsa.');
        }

        $model = model(PaymentModel::class);
        // Percobaan lama yang masih pending dianggap gagal (diganti metode baru)
        $model->where('booking_id', $booking['id'])->where('payment_status', 'pending')
            ->set(['payment_status' => 'failed'])->update();

        $reference = 'PAY-' . date('ymdHis') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $id        = $model->insert([
            'booking_id'        => $booking['id'],
            'payment_reference' => $reference,
            'payment_method'    => $method,
            'payment_code'      => $this->createCharge($method, $reference, (float) $booking['total_amount']),
            'amount'            => $booking['total_amount'],
            'payment_status'    => 'pending',
            'expired_at'        => $booking['expired_at'],
        ], true);

        log_activity('payment.create', "Pembayaran {$reference} ({$method}) untuk booking {$booking['booking_code']}");

        return $model->find($id);
    }

    /** Simulasi pembuatan tagihan di gateway: kembalikan nomor VA / kode bayar. */
    protected function createCharge(string $method, string $reference, float $amount): string
    {
        $num = substr(preg_replace('/\D/', '', $reference) . random_int(1000, 9999), -10);
        return match ($method) {
            'va_bca'     => '39358' . $num,
            'va_bni'     => '8810' . $num,
            'va_mandiri' => '89508' . $num,
            'qris'       => 'QRIS|TiketKu|' . $reference . '|' . (int) $amount,
            'ewallet'    => 'EW-' . $num,
            default      => 'BCA 1234567890 a.n. PT TiketKu Indonesia',
        };
    }

    public function sign(string $rawBody): string
    {
        return hash_hmac('sha256', $rawBody, $this->config->webhookSecret);
    }

    /**
     * Proses notifikasi dari payment gateway (FR-039..FR-043).
     *
     * @return array{status:int, message:string}
     */
    public function handleNotification(string $rawBody, ?string $signature): array
    {
        $data     = json_decode($rawBody, true);
        $sigValid = $signature !== null && hash_equals($this->sign($rawBody), $signature);
        $payment  = is_array($data) && isset($data['reference'])
            ? model(PaymentModel::class)->where('payment_reference', (string) $data['reference'])->first()
            : null;
        $eventId  = is_array($data) ? (string) ($data['event_id'] ?? '') : '';

        $log = function (string $result) use ($payment, $eventId, $rawBody, $sigValid) {
            model(PaymentLogModel::class)->insert([
                'payment_id'       => $payment['id'] ?? null,
                'gateway_event_id' => $eventId !== '' ? mb_substr($eventId, 0, 100) : null,
                'payload'          => mb_substr($rawBody, 0, 60000),
                'signature_valid'  => $sigValid ? 1 : 0,
                'result'           => $result,
                'processed_at'     => date('Y-m-d H:i:s'),
            ]);
        };

        if (! $sigValid) {
            $log('rejected: invalid signature');
            return ['status' => 401, 'message' => 'Invalid signature'];
        }
        if (! is_array($data) || $eventId === '' || empty($data['status'])) {
            $log('rejected: invalid payload');
            return ['status' => 400, 'message' => 'Invalid payload'];
        }
        if (! $payment) {
            $log('rejected: unknown reference');
            return ['status' => 404, 'message' => 'Payment not found'];
        }

        // Idempotency: event notifikasi yang sama tidak diproses dua kali
        $dup = model(PaymentLogModel::class)->where('gateway_event_id', $eventId)
            ->where('signature_valid', 1)->like('result', 'processed', 'after')->countAllResults();
        if ($dup > 0) {
            $log('ignored: duplicate event');
            return ['status' => 200, 'message' => 'Already processed'];
        }

        // Nominal harus cocok dengan tagihan
        if (round((float) ($data['amount'] ?? -1), 2) !== round((float) $payment['amount'], 2)) {
            $log('rejected: amount mismatch');
            return ['status' => 422, 'message' => 'Amount mismatch'];
        }

        $status = strtolower((string) $data['status']);
        try {
            $result = match ($status) {
                'paid', 'settlement', 'success' => $this->markPaid((int) $payment['id']),
                'failed', 'deny', 'cancel'      => $this->markFailed((int) $payment['id'], 'failed'),
                'expired', 'expire'             => $this->markFailed((int) $payment['id'], 'expired'),
                default                         => 'ignored: unknown status',
            };
        } catch (\Throwable $e) {
            $log('error: ' . $e->getMessage());
            return ['status' => 500, 'message' => 'Processing error'];
        }

        $log(str_starts_with($result, 'ignored') ? $result : 'processed: ' . $result);
        return ['status' => 200, 'message' => $result];
    }

    /**
     * Tandai pembayaran sukses -> booking Paid -> stok reserved menjadi sold -> terbitkan e-ticket.
     * Idempoten & atomik.
     */
    public function markPaid(int $paymentId, ?int $verifiedBy = null): string
    {
        $payment = model(PaymentModel::class)->find($paymentId);
        if (! $payment) {
            throw new RuntimeException('Pembayaran tidak ditemukan.');
        }
        if ($payment['payment_status'] === 'paid') {
            return 'already paid';
        }

        $now = date('Y-m-d H:i:s');
        $this->db->transBegin();
        try {
            // Hanya satu pembayaran sukses yang boleh menyelesaikan booking
            $this->db->query(
                "UPDATE bookings SET status = 'paid', paid_at = ?, updated_at = ? WHERE id = ? AND status = 'pending'",
                [$now, $now, $payment['booking_id']]
            );
            if ($this->db->affectedRows() !== 1) {
                // Booking sudah expired/cancelled/paid lewat pembayaran lain: catat untuk refund manual
                $this->db->query(
                    "UPDATE payments SET payment_status = 'paid', paid_at = ?, verified_by = ?, updated_at = ? WHERE id = ? AND payment_status <> 'paid'",
                    [$now, $verifiedBy, $now, $paymentId]
                );
                $this->db->transCommit();
                log_activity('payment.orphan', "Pembayaran {$payment['payment_reference']} diterima tetapi booking tidak lagi pending - perlu refund manual", $verifiedBy);
                return 'paid but booking not pending (needs manual refund)';
            }

            $this->db->query(
                "UPDATE payments SET payment_status = 'paid', paid_at = ?, verified_by = ?, updated_at = ? WHERE id = ?",
                [$now, $verifiedBy, $now, $paymentId]
            );
            // Percobaan pembayaran lain untuk booking ini dibatalkan
            $this->db->query(
                "UPDATE payments SET payment_status = 'failed', updated_at = ? WHERE booking_id = ? AND id <> ? AND payment_status = 'pending'",
                [$now, $payment['booking_id'], $paymentId]
            );
            // Pindahkan reserved -> sold
            foreach (model(BookingItemModel::class)->where('booking_id', $payment['booking_id'])->findAll() as $it) {
                $this->db->query(
                    'UPDATE ticket_categories SET reserved_qty = GREATEST(reserved_qty - ?, 0), sold_qty = sold_qty + ?, updated_at = ? WHERE id = ?',
                    [(int) $it['quantity'], (int) $it['quantity'], $now, $it['ticket_category_id']]
                );
            }
            $issued = service('ticketService')->issueForBooking((int) $payment['booking_id']);

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Transaksi database gagal.');
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }

        $booking = model(BookingModel::class)->find($payment['booking_id']);
        log_activity('payment.paid', "Booking {$booking['booking_code']} lunas, {$issued} e-ticket diterbitkan", $verifiedBy ?? (int) $booking['user_id']);
        service('notificationService')->sendTickets((int) $booking['id']);

        return "paid, {$issued} tickets issued";
    }

    public function markFailed(int $paymentId, string $status = 'failed'): string
    {
        $this->db->query(
            "UPDATE payments SET payment_status = ?, updated_at = ? WHERE id = ? AND payment_status = 'pending'",
            [$status, date('Y-m-d H:i:s'), $paymentId]
        );
        if ($status === 'expired') {
            $payment = model(PaymentModel::class)->find($paymentId);
            service('bookingService')->release((int) $payment['booking_id'], 'expired');
        }
        return $status;
    }

    /** Refund booking yang sudah Paid (admin): tiket dibatalkan & stok dikembalikan. */
    public function refund(int $bookingId, int $adminId): void
    {
        $now = date('Y-m-d H:i:s');
        $this->db->transBegin();
        try {
            $this->db->query("UPDATE bookings SET status = 'refunded', updated_at = ? WHERE id = ? AND status = 'paid'", [$now, $bookingId]);
            if ($this->db->affectedRows() !== 1) {
                throw new RuntimeException('Hanya booking berstatus Paid yang dapat di-refund.');
            }
            $this->db->query("UPDATE payments SET payment_status = 'refunded', updated_at = ? WHERE booking_id = ? AND payment_status = 'paid'", [$now, $bookingId]);
            foreach (model(BookingItemModel::class)->where('booking_id', $bookingId)->findAll() as $it) {
                $this->db->query(
                    'UPDATE ticket_categories SET sold_qty = GREATEST(sold_qty - ?, 0), updated_at = ? WHERE id = ?',
                    [(int) $it['quantity'], $now, $it['ticket_category_id']]
                );
            }
            service('ticketService')->cancelForBooking($bookingId);
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
        log_activity('booking.refund', "Booking #{$bookingId} di-refund", $adminId);
    }

    /**
     * Sandbox: simulasikan notifikasi gateway (dipakai halaman simulasi pembayaran).
     * Payload ditandatangani lalu diproses lewat jalur yang sama dengan webhook asli.
     */
    public function simulate(array $payment, string $status): array
    {
        $body = json_encode([
            'event_id'  => 'evt_' . bin2hex(random_bytes(8)),
            'reference' => $payment['payment_reference'],
            'status'    => $status,
            'amount'    => (float) $payment['amount'],
            'method'    => $payment['payment_method'],
            'timestamp' => date(DATE_ATOM),
        ]);

        return $this->handleNotification($body, $this->sign($body));
    }
}
