<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\CheckInModel;
use App\Models\ETicketModel;
use App\Models\EventOfficerModel;
use RuntimeException;

/**
 * Penerbitan e-ticket (PRD 4.6) dan validasi QR saat check-in (PRD 4.7, 11.4).
 */
class TicketService
{
    protected $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    /**
     * Terbitkan e-ticket untuk booking yang sudah Paid. Idempoten:
     * item yang sudah punya tiket tidak diterbitkan ulang.
     *
     * @return int jumlah tiket baru
     */
    public function issueForBooking(int $bookingId): int
    {
        $booking = model(BookingModel::class)->find($bookingId);
        if (! $booking || $booking['status'] !== 'paid') {
            throw new RuntimeException('E-ticket hanya diterbitkan untuk booking berstatus Paid.');
        }

        $ticketModel = model(ETicketModel::class);
        $created     = 0;
        foreach (model(BookingItemModel::class)->where('booking_id', $bookingId)->findAll() as $item) {
            $existing = $ticketModel->where('booking_item_id', $item['id'])->countAllResults();
            $attendees = json_decode($item['attendees'] ?? '[]', true) ?: [];
            for ($i = $existing; $i < (int) $item['quantity']; $i++) {
                $att = $attendees[$i] ?? [];
                $ticketModel->insert([
                    'booking_item_id' => $item['id'],
                    'ticket_code'     => $this->uniqueCode(),
                    'attendee_name'   => trim($att['name'] ?? '') ?: $booking['customer_name'],
                    'attendee_email'  => trim($att['email'] ?? '') ?: $booking['customer_email'],
                    'qr_token'        => bin2hex(random_bytes(20)), // token acak 160-bit, bukan nomor urut
                    'status'          => 'valid',
                    'issued_at'       => date('Y-m-d H:i:s'),
                ]);
                $created++;
            }
        }

        return $created;
    }

    /** Batalkan semua tiket dalam booking (dipakai saat refund). */
    public function cancelForBooking(int $bookingId): void
    {
        $itemIds = model(BookingItemModel::class)->where('booking_id', $bookingId)->findColumn('id') ?? [];
        if ($itemIds) {
            model(ETicketModel::class)->whereIn('booking_item_id', $itemIds)->where('status', 'valid')
                ->set(['status' => 'cancelled'])->update();
        }
    }

    /** Apakah user boleh melakukan check-in untuk event ini. */
    public function canScan(array $user, array $event): bool
    {
        return match ($user['role']) {
            'admin'     => true,
            'organizer' => (int) $event['organizer_id'] === (int) $user['id'],
            'officer'   => model(EventOfficerModel::class)->where(['event_id' => $event['id'], 'officer_id' => $user['id']])->countAllResults() > 0,
            default     => false,
        };
    }

    /**
     * Validasi QR token & check-in atomik.
     *
     * @return array{success: bool, code: string, message: string, ticket: ?array}
     */
    public function checkIn(string $token, int $eventId, int $officerId): array
    {
        $token  = trim($token);
        $ticket = null;
        if (preg_match('/^[a-f0-9]{40}$/', $token)) {
            $ticket = model(ETicketModel::class)->withDetails()->where('e_tickets.qr_token', $token)->first();
        }

        $reject = function (string $code, string $message) use ($ticket, $eventId, $officerId, $token) {
            model(CheckInModel::class)->insert([
                'e_ticket_id'   => $ticket['id'] ?? null,
                'event_id'      => $eventId,
                'officer_id'    => $officerId,
                'scanned_token' => mb_substr($token, 0, 100),
                'checkin_time'  => date('Y-m-d H:i:s'),
                'status'        => 'rejected',
                'message'       => $message,
            ]);
            return ['success' => false, 'code' => $code, 'message' => $message, 'ticket' => $ticket];
        };

        if (! $ticket) {
            return $reject('not_found', 'Tiket tidak dikenali / QR tidak valid.');
        }
        if ((int) $ticket['event_id'] !== $eventId) {
            return $reject('wrong_event', 'Tiket ini untuk acara lain: ' . $ticket['event_name']);
        }
        if ($ticket['booking_status'] !== 'paid') {
            return $reject('unpaid', 'Pembayaran tiket belum terverifikasi.');
        }
        if ($ticket['status'] === 'cancelled') {
            return $reject('cancelled', 'Tiket sudah dibatalkan.');
        }
        if ($ticket['status'] === 'used') {
            return $reject('used', 'Tiket SUDAH DIGUNAKAN pada ' . tgl_jam($ticket['used_at']) . '.');
        }

        // Update bersyarat: hanya satu petugas yang bisa berhasil walau scan bersamaan
        $now = date('Y-m-d H:i:s');
        $this->db->query('UPDATE e_tickets SET status = \'used\', used_at = ? WHERE id = ? AND status = \'valid\'', [$now, $ticket['id']]);
        if ($this->db->affectedRows() !== 1) {
            return $reject('used', 'Tiket SUDAH DIGUNAKAN.');
        }

        model(CheckInModel::class)->insert([
            'e_ticket_id'   => $ticket['id'],
            'event_id'      => $eventId,
            'officer_id'    => $officerId,
            'scanned_token' => $token,
            'checkin_time'  => $now,
            'status'        => 'success',
            'message'       => 'Check-in berhasil',
        ]);
        $ticket['status']  = 'used';
        $ticket['used_at'] = $now;

        return ['success' => true, 'code' => 'ok', 'message' => 'Check-in berhasil. Selamat datang!', 'ticket' => $ticket];
    }

    protected function uniqueCode(): string
    {
        $model = model(ETicketModel::class);
        do {
            $code = 'ET-' . strtoupper(bin2hex(random_bytes(5)));
        } while ($model->where('ticket_code', $code)->countAllResults() > 0);

        return $code;
    }
}
