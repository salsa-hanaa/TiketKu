<?php

namespace App\Controllers;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\PaymentModel;
use RuntimeException;

/** Pemesanan tiket oleh customer (PRD 4.4). */
class BookingController extends BaseController
{
    /** Riwayat pemesanan (FR-035). */
    public function index()
    {
        $status = (string) $this->request->getGet('status');
        $model  = model(BookingModel::class)->withEvent()->where('bookings.user_id', $this->user['id']);
        if ($status !== '') {
            $model->where('bookings.status', $status);
        }

        return $this->render('customer/bookings', [
            'title'    => 'Riwayat Pemesanan',
            'bookings' => $model->orderBy('bookings.created_at', 'DESC')->paginate(10),
            'pager'    => $model->pager,
            'status'   => $status,
        ]);
    }

    /** Simpan pilihan tiket dari halaman event lalu tampilkan checkout. */
    public function select()
    {
        $eventId = (int) $this->request->getPost('event_id');
        $qty     = (array) $this->request->getPost('qty');
        try {
            service('bookingService')->prepare($eventId, $qty);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
        session()->set('checkout', ['event_id' => $eventId, 'qty' => array_map('intval', $qty)]);

        return redirect()->to('/customer/checkout');
    }

    /** Halaman checkout: data pemesan, peserta, ringkasan biaya. */
    public function checkout()
    {
        $sel = session()->get('checkout');
        if (! $sel) {
            return redirect()->to('/events')->with('error', 'Silakan pilih tiket terlebih dahulu.');
        }
        try {
            $prep = service('bookingService')->prepare((int) $sel['event_id'], $sel['qty']);
        } catch (RuntimeException $e) {
            session()->remove('checkout');
            return redirect()->to('/events')->with('error', $e->getMessage());
        }

        return $this->render('customer/checkout', [
            'title'   => 'Checkout',
            'event'   => model(\App\Models\EventModel::class)->withDetails()->where('events.id', $sel['event_id'])->first(),
            'lines'   => $prep['lines'],
            'summary' => $prep['summary'],
            'profile' => model(\App\Models\UserModel::class)->find($this->user['id']),
            'timeout' => config('Tiketin')->paymentTimeoutMinutes,
        ]);
    }

    /** Membuat booking (POST /customer/bookings). */
    public function store()
    {
        $sel = session()->get('checkout');
        if (! $sel) {
            return redirect()->to('/events')->with('error', 'Sesi checkout berakhir. Silakan pilih tiket lagi.');
        }
        $rules = [
            'customer_name'  => 'required|min_length[3]|max_length[100]',
            'customer_email' => 'required|valid_email|max_length[150]',
            'customer_phone' => 'required|regex_match[/^[0-9+\-\s]{8,20}$/]',
            'attendees.*.*.name'  => 'permit_empty|max_length[100]',
            'attendees.*.*.email' => 'permit_empty|valid_email',
            'agree'          => 'required',
        ];
        $messages = ['agree' => ['required' => 'Anda harus menyetujui syarat & ketentuan.'], 'customer_phone' => ['regex_match' => 'Nomor telepon tidak valid.']];
        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $booking = service('bookingService')->create(
                $this->user['id'],
                (int) $sel['event_id'],
                $sel['qty'],
                [
                    'name'  => trim((string) $this->request->getPost('customer_name')),
                    'email' => trim((string) $this->request->getPost('customer_email')),
                    'phone' => trim((string) $this->request->getPost('customer_phone')),
                ],
                (array) $this->request->getPost('attendees')
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
        session()->remove('checkout');

        return redirect()->to('/customer/bookings/' . $booking['booking_code'])
            ->with('success', 'Booking berhasil dibuat. Selesaikan pembayaran sebelum batas waktu.');
    }

    /** Detail booking + ringkasan tagihan (FR-036). */
    public function show(string $code)
    {
        $booking = $this->ownBooking($code);

        return $this->render('customer/booking_detail', [
            'title'    => 'Booking ' . $booking['booking_code'],
            'booking'  => $booking,
            'items'    => model(BookingItemModel::class)->where('booking_id', $booking['id'])->findAll(),
            'payments' => model(PaymentModel::class)->where('booking_id', $booking['id'])->orderBy('id', 'DESC')->findAll(),
            'tickets'  => model(ETicketModel::class)->withDetails()->where('bookings.id', $booking['id'])->findAll(),
            'methods'  => config('Tiketin')->paymentMethods,
        ]);
    }

    public function cancel(string $code)
    {
        $booking = $this->ownBooking($code);
        if (service('bookingService')->release((int) $booking['id'], 'cancelled')) {
            log_activity('booking.cancel', "Booking {$code} dibatalkan oleh customer");
            return redirect()->back()->with('success', 'Booking dibatalkan dan kuota tiket dikembalikan.');
        }
        return redirect()->back()->with('error', 'Booking tidak dapat dibatalkan.');
    }

    /** PDF semua tiket dalam satu booking. */
    public function pdf(string $code)
    {
        $booking = $this->ownBooking($code);
        $tickets = model(ETicketModel::class)->withDetails()->where('bookings.id', $booking['id'])->where('e_tickets.status !=', 'cancelled')->findAll();
        if (! $tickets) {
            return redirect()->back()->with('error', 'E-ticket belum tersedia.');
        }

        return $this->response->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="eticket-' . $booking['booking_code'] . '.pdf"')
            ->setBody(service('eticketPdf')->render($tickets));
    }

    private function ownBooking(string $code): array
    {
        $booking = model(BookingModel::class)->findByCode($code);
        if (! $booking || (int) $booking['user_id'] !== (int) $this->user['id']) {
            $this->notFound('Booking tidak ditemukan.');
        }
        return $booking;
    }
}
