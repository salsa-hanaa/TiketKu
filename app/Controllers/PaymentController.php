<?php

namespace App\Controllers;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\PaymentModel;
use RuntimeException;

/** Pembayaran oleh customer (PRD 4.5). */
class PaymentController extends BaseController
{
    /** POST /customer/payments - buat transaksi pembayaran. */
    public function store()
    {
        $booking = model(BookingModel::class)->findByCode((string) $this->request->getPost('booking_code'));
        if (! $booking || (int) $booking['user_id'] !== (int) $this->user['id']) {
            return $this->notFound('Booking tidak ditemukan.');
        }
        try {
            $payment = service('paymentService')->create($booking, (string) $this->request->getPost('payment_method'));
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->to('/customer/payments/' . $payment['payment_reference']);
    }

    /** Instruksi pembayaran (VA / QRIS / transfer). */
    public function show(string $reference)
    {
        [$payment, $booking] = $this->ownPayment($reference);

        return $this->render('customer/payment', [
            'title'   => 'Pembayaran',
            'payment' => $payment,
            'booking' => $booking,
            'methods' => config('Tiketin')->paymentMethods,
            'sandbox' => config('Tiketin')->paymentGateway === 'sandbox',
            'qr'      => $payment['payment_method'] === 'qris' ? service('qrcode')->dataUri($payment['payment_code'], 5) : null,
        ]);
    }

    /** Sandbox: simulasi notifikasi sukses/gagal dari payment gateway. */
    public function simulate(string $reference)
    {
        if (config('Tiketin')->paymentGateway !== 'sandbox' || ENVIRONMENT === 'production') {
            return $this->notFound();
        }
        [$payment] = $this->ownPayment($reference);
        if ($payment['payment_method'] === 'transfer') {
            return redirect()->back()->with('error', 'Transfer bank diverifikasi manual oleh admin/organizer.');
        }
        $status = $this->request->getPost('status') === 'failed' ? 'failed' : 'paid';
        $result = service('paymentService')->simulate($payment, $status);

        if ($result['status'] !== 200) {
            return redirect()->back()->with('error', 'Notifikasi ditolak: ' . $result['message']);
        }
        $booking = model(BookingModel::class)->find($payment['booking_id']);

        return $status === 'paid'
            ? redirect()->to('/customer/bookings/' . $booking['booking_code'])->with('success', 'Pembayaran berhasil! E-ticket Anda sudah terbit.')
            : redirect()->to('/customer/bookings/' . $booking['booking_code'])->with('error', 'Pembayaran gagal. Silakan coba metode lain.');
    }

    /** Bukti transaksi (FR-044). */
    public function receipt(string $reference)
    {
        [$payment, $booking] = $this->ownPayment($reference);
        if ($payment['payment_status'] !== 'paid') {
            return redirect()->back()->with('error', 'Bukti transaksi tersedia setelah pembayaran berhasil.');
        }

        return view('customer/receipt', [
            'payment' => $payment,
            'booking' => $booking,
            'items'   => model(BookingItemModel::class)->where('booking_id', $booking['id'])->findAll(),
            'methods' => config('Tiketin')->paymentMethods,
        ]);
    }

    private function ownPayment(string $reference): array
    {
        $payment = model(PaymentModel::class)->where('payment_reference', $reference)->first();
        $booking = $payment ? model(BookingModel::class)->withEvent()->where('bookings.id', $payment['booking_id'])->first() : null;
        if (! $booking || (int) $booking['user_id'] !== (int) $this->user['id']) {
            $this->notFound('Pembayaran tidak ditemukan.');
        }
        return [$payment, $booking];
    }
}
