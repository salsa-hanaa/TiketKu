<?php

use Tests\Support\Tiketin\TiketinTestCase;

/**
 * Pembayaran & callback gateway (PRD 4.5, 11.5).
 *
 * @internal
 */
final class PaymentServiceTest extends TiketinTestCase
{
    private function pendingPayment(): array
    {
        $b = service('bookingService')->create(5, 1, [3 => 2], $this->customer());
        return service('paymentService')->create($b, 'va_bca');
    }

    private function notify(array $payment, array $override = [], ?string $sig = null): array
    {
        $body = json_encode($override + ['event_id' => 'evt_' . uniqid(), 'reference' => $payment['payment_reference'], 'status' => 'paid', 'amount' => (float) $payment['amount']]);
        $svc  = service('paymentService');
        return $svc->handleNotification($body, $sig ?? $svc->sign($body));
    }

    public function testInvalidSignatureRejected(): void
    {
        $p = $this->pendingPayment();
        $this->assertSame(401, $this->notify($p, [], 'forged')['status']);
        $this->seeInDatabase('payments', ['id' => $p['id'], 'payment_status' => 'pending']);
        $this->seeInDatabase('payment_logs', ['payment_id' => $p['id'], 'signature_valid' => 0]);
    }

    public function testAmountMismatchRejected(): void
    {
        $p = $this->pendingPayment();
        $this->assertSame(422, $this->notify($p, ['amount' => 1000])['status']);
        $this->seeInDatabase('payments', ['id' => $p['id'], 'payment_status' => 'pending']);
    }

    public function testPaidCallbackMovesStockAndIssuesTickets(): void
    {
        $p = $this->pendingPayment();
        $this->assertSame(200, $this->notify($p)['status']);

        $this->seeInDatabase('bookings', ['id' => $p['booking_id'], 'status' => 'paid']);
        $stock = $this->ticketStock(3);
        $this->assertSame(0, (int) $stock['reserved_qty']);
        $this->assertSame(2, (int) $stock['sold_qty']);
        $tickets = $this->db->table('e_tickets')->countAllResults();
        $this->assertSame(2, $tickets);
    }

    public function testReplayDoesNotIssueDuplicateTickets(): void
    {
        $p    = $this->pendingPayment();
        $body = json_encode(['event_id' => 'evt_same', 'reference' => $p['payment_reference'], 'status' => 'paid', 'amount' => (float) $p['amount']]);
        $svc  = service('paymentService');
        $svc->handleNotification($body, $svc->sign($body));
        $second = $svc->handleNotification($body, $svc->sign($body));

        $this->assertSame('Already processed', $second['message']);
        $this->assertSame(2, $this->db->table('e_tickets')->countAllResults());
        $this->assertSame(2, (int) $this->ticketStock(3)['sold_qty']);
    }

    public function testFailedCallbackKeepsBookingPending(): void
    {
        $p = $this->pendingPayment();
        $this->notify($p, ['status' => 'failed']);
        $this->seeInDatabase('payments', ['id' => $p['id'], 'payment_status' => 'failed']);
        $this->seeInDatabase('bookings', ['id' => $p['booking_id'], 'status' => 'pending']);
    }

    public function testExpiredCallbackReleasesStock(): void
    {
        $p = $this->pendingPayment();
        $this->notify($p, ['status' => 'expired']);
        $this->seeInDatabase('bookings', ['id' => $p['booking_id'], 'status' => 'expired']);
        $this->assertSame(0, (int) $this->ticketStock(3)['reserved_qty']);
    }

    public function testPaymentAfterExpiryDoesNotResurrectBooking(): void
    {
        $p = $this->pendingPayment();
        service('bookingService')->release((int) $p['booking_id'], 'expired');
        $this->db->table('payments')->where('id', $p['id'])->update(['payment_status' => 'pending']);

        $res = service('paymentService')->markPaid((int) $p['id']);
        $this->assertStringContainsString('refund', $res);
        $this->seeInDatabase('bookings', ['id' => $p['booking_id'], 'status' => 'expired']);
        $this->assertSame(0, $this->db->table('e_tickets')->countAllResults());
    }

    public function testRefundCancelsTicketsAndReturnsStock(): void
    {
        $b = $this->paidBooking();
        service('paymentService')->refund((int) $b['id'], 1);

        $this->seeInDatabase('bookings', ['id' => $b['id'], 'status' => 'refunded']);
        $this->assertSame(0, (int) $this->ticketStock(3)['sold_qty']);
        $this->assertSame(0, $this->db->table('e_tickets')->where('status', 'valid')->countAllResults());
    }
}
