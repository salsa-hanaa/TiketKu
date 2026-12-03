<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\EventModel;
use App\Models\PaymentModel;

/** Data booking untuk admin & organizer. */
class BookingController extends BaseController
{
    public function index()
    {
        $status  = (string) $this->request->getGet('status');
        $eventId = (int) $this->request->getGet('event_id');
        $model   = model(BookingModel::class)->withEvent()->scopeFor($this->user);
        if ($status !== '') {
            $model->where('bookings.status', $status);
        }
        if ($eventId) {
            $model->where('bookings.event_id', $eventId);
        }

        return $this->render('admin/bookings/index', [
            'title'    => 'Data Pemesanan',
            'bookings' => $model->orderBy('bookings.created_at', 'DESC')->findAll(500),
            'events'   => model(EventModel::class)->scopeFor($this->user)->orderBy('event_date', 'DESC')->findAll(),
            'status'   => $status,
            'eventId'  => $eventId,
        ]);
    }

    public function show(string $code)
    {
        $booking = $this->scopedBooking($code);
        return $this->render('admin/bookings/show', [
            'title'    => 'Booking ' . $code,
            'booking'  => $booking,
            'items'    => model(BookingItemModel::class)->where('booking_id', $booking['id'])->findAll(),
            'payments' => model(PaymentModel::class)->where('booking_id', $booking['id'])->orderBy('id', 'DESC')->findAll(),
            'tickets'  => model(ETicketModel::class)->withDetails()->where('bookings.id', $booking['id'])->findAll(),
            'methods'  => config('Tiketin')->paymentMethods,
        ]);
    }

    public function cancel(string $code)
    {
        $booking = $this->scopedBooking($code);
        if (service('bookingService')->release((int) $booking['id'], 'cancelled')) {
            log_activity('booking.cancel', "Booking {$code} dibatalkan oleh pengelola");
            return redirect()->back()->with('success', 'Booking dibatalkan, kuota dikembalikan.');
        }
        return redirect()->back()->with('error', 'Hanya booking Pending yang bisa dibatalkan.');
    }

    public function refund(string $code)
    {
        $booking = $this->scopedBooking($code);
        try {
            service('paymentService')->refund((int) $booking['id'], $this->user['id']);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
        return redirect()->back()->with('success', 'Booking di-refund. E-ticket dibatalkan dan kuota dikembalikan.');
    }

    private function scopedBooking(string $code): array
    {
        $booking = model(BookingModel::class)->findByCode($code);
        if (! $booking || ($this->user['role'] === 'organizer' && (int) $booking['organizer_id'] !== $this->user['id'])) {
            $this->notFound('Booking tidak ditemukan.');
        }
        return $booking;
    }
}
