<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CheckInModel;
use App\Models\EventModel;

/** QR Code Validation / check-in (PRD 4.7). */
class ValidationController extends BaseController
{
    /** Pilih acara. */
    public function index()
    {
        $events = model(EventModel::class)->withDetails()->scopeFor($this->user)
            ->whereIn('events.status', ['published', 'archived'])
            ->where('events.event_date >=', date('Y-m-d', strtotime('-7 days')))
            ->orderBy('events.event_date')->findAll();

        return $this->render('admin/checkin/index', ['title' => 'Validasi Tiket', 'events' => $events]);
    }

    /** Halaman pemindai untuk satu acara. */
    public function scanner(int $eventId)
    {
        $event = $this->scannableEvent($eventId);
        return $this->render('admin/checkin/scanner', [
            'title'   => 'Scan Tiket - ' . $event['event_name'],
            'event'   => $event,
            'summary' => $this->summary($eventId),
            'history' => $this->history($eventId),
        ]);
    }

    /** POST (AJAX) - validasi token QR. */
    public function validateTicket(int $eventId)
    {
        $this->scannableEvent($eventId);
        $token  = (string) ($this->request->getJSON(true)['token'] ?? $this->request->getPost('token'));
        $result = service('ticketService')->checkIn($token, $eventId, $this->user['id']);
        $t      = $result['ticket'];

        return $this->response->setJSON([
            'success' => $result['success'],
            'code'    => $result['code'],
            'message' => $result['message'],
            'ticket'  => $t ? [
                'ticket_code'   => $t['ticket_code'],
                'attendee_name' => $t['attendee_name'],
                'ticket_name'   => $t['ticket_name'],
                'booking_code'  => $t['booking_code'],
                'event_name'    => $t['event_name'],
                'status'        => $t['status'],
                'used_at'       => $t['used_at'] ? tgl_jam($t['used_at']) : null,
            ] : null,
            'summary' => $this->summary($eventId),
        ]);
    }

    /** Rekap kehadiran (FR-060). */
    public function attendance(int $eventId)
    {
        $event = $this->scannableEvent($eventId);
        return $this->render('admin/checkin/attendance', [
            'title'   => 'Rekap Kehadiran',
            'event'   => $event,
            'summary' => $this->summary($eventId),
            'history' => $this->history($eventId, 1000),
        ]);
    }

    private function scannableEvent(int $id): array
    {
        $event = model(EventModel::class)->withDetails()->where('events.id', $id)->first();
        if (! $event || ! service('ticketService')->canScan($this->user, $event)) {
            $this->notFound('Anda tidak ditugaskan pada acara ini.');
        }
        return $event;
    }

    private function summary(int $eventId): array
    {
        $row = db_connect()->table('e_tickets t')
            ->select("SUM(CASE WHEN t.status IN ('valid','used') THEN 1 ELSE 0 END) AS issued, SUM(CASE WHEN t.status = 'used' THEN 1 ELSE 0 END) AS used", false)
            ->join('booking_items i', 'i.id = t.booking_item_id')->join('bookings b', 'b.id = i.booking_id')
            ->where('b.event_id', $eventId)->get()->getRowArray();
        $issued = (int) ($row['issued'] ?? 0);
        $used   = (int) ($row['used'] ?? 0);
        return ['issued' => $issued, 'used' => $used, 'remaining' => $issued - $used, 'pct' => $issued ? round($used / $issued * 100) : 0];
    }

    private function history(int $eventId, int $limit = 15): array
    {
        return model(CheckInModel::class)->select('check_ins.*, e_tickets.attendee_name, e_tickets.ticket_code, users.name AS officer_name')
            ->join('e_tickets', 'e_tickets.id = check_ins.e_ticket_id', 'left')
            ->join('users', 'users.id = check_ins.officer_id')
            ->where('check_ins.event_id', $eventId)->orderBy('check_ins.id', 'DESC')->findAll($limit);
    }
}
