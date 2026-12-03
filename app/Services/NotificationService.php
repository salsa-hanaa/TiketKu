<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Models\ETicketModel;
use Config\Tiketin;

/** Pengiriman email (e-ticket & reset password). Gagal kirim tidak menggagalkan transaksi. */
class NotificationService
{
    public function sendTickets(int $bookingId): bool
    {
        $emailConfig = config('Email');
        if (empty($emailConfig->SMTPHost)) {
            return false; // email belum dikonfigurasi
        }
        try {
            $booking = model(BookingModel::class)->withEvent()->where('bookings.id', $bookingId)->first();
            $tickets = model(ETicketModel::class)->withDetails()->where('bookings.id', $bookingId)->findAll();
            $pdf     = service('eticketPdf')->render($tickets);

            $email = service('email');
            $email->setFrom(config(Tiketin::class)->mailFrom, config(Tiketin::class)->appName);
            $email->setTo($booking['customer_email']);
            $email->setSubject('E-Ticket ' . $booking['event_name'] . ' - ' . $booking['booking_code']);
            $email->setMailType('html');
            $email->setMessage(view('emails/eticket', ['booking' => $booking, 'tickets' => $tickets]));
            $email->attach($pdf, 'attachment', 'eticket-' . $booking['booking_code'] . '.pdf', 'application/pdf');

            $ok = $email->send(false);
            if (! $ok) {
                log_message('warning', 'Email e-ticket gagal: ' . $email->printDebugger(['headers']));
            }
            return $ok;
        } catch (\Throwable $e) {
            log_message('error', 'sendTickets: ' . $e->getMessage());
            return false;
        }
    }

    public function sendResetLink(array $user, string $link): bool
    {
        $emailConfig = config('Email');
        if (empty($emailConfig->SMTPHost)) {
            return false;
        }
        try {
            $email = service('email');
            $email->setFrom(config(Tiketin::class)->mailFrom, config(Tiketin::class)->appName);
            $email->setTo($user['email']);
            $email->setSubject('Reset Password TiketKu');
            $email->setMailType('html');
            $email->setMessage(view('emails/reset', ['user' => $user, 'link' => $link]));
            return $email->send();
        } catch (\Throwable $e) {
            log_message('error', 'sendResetLink: ' . $e->getMessage());
            return false;
        }
    }
}
