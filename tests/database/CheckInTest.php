<?php

use Tests\Support\Tiketin\TiketinTestCase;

/**
 * E-ticket & validasi QR (PRD 4.6, 4.7, 11.4).
 *
 * @internal
 */
final class CheckInTest extends TiketinTestCase
{
    private function firstTicket(): array
    {
        return $this->db->table('e_tickets')->orderBy('id')->get()->getRowArray();
    }

    public function testTicketsHaveUniqueRandomTokens(): void
    {
        $this->paidBooking([2 => 4]);
        $tokens = array_column($this->db->table('e_tickets')->get()->getResultArray(), 'qr_token');

        $this->assertCount(4, $tokens);
        $this->assertCount(4, array_unique($tokens));
        foreach ($tokens as $t) {
            $this->assertMatchesRegularExpression('/^[a-f0-9]{40}$/', $t);
        }
    }

    public function testValidCheckInThenReuseRejected(): void
    {
        $this->paidBooking();
        $t = $this->firstTicket();

        $first = service('ticketService')->checkIn($t['qr_token'], 1, 4);
        $this->assertTrue($first['success']);
        $this->seeInDatabase('e_tickets', ['id' => $t['id'], 'status' => 'used']);

        $again = service('ticketService')->checkIn($t['qr_token'], 1, 4);
        $this->assertFalse($again['success']);
        $this->assertSame('used', $again['code']);
        $this->assertSame(1, $this->db->table('check_ins')->where(['e_ticket_id' => $t['id'], 'status' => 'success'])->countAllResults());
    }

    public function testTicketForOtherEventRejected(): void
    {
        $this->paidBooking();
        $r = service('ticketService')->checkIn($this->firstTicket()['qr_token'], 2, 4);
        $this->assertSame('wrong_event', $r['code']);
    }

    public function testUnknownTokenRejectedAndLogged(): void
    {
        $r = service('ticketService')->checkIn("' OR 1=1 --", 1, 4);
        $this->assertSame('not_found', $r['code']);
        $this->seeInDatabase('check_ins', ['event_id' => 1, 'status' => 'rejected']);
    }

    public function testRefundedTicketRejected(): void
    {
        $b = $this->paidBooking();
        service('paymentService')->refund((int) $b['id'], 1);
        $r = service('ticketService')->checkIn($this->firstTicket()['qr_token'], 1, 4);
        $this->assertFalse($r['success']);
    }

    public function testOfficerScopeFollowsAssignment(): void
    {
        $svc = service('ticketService');
        $officer = ['id' => 4, 'role' => 'officer'];
        $this->assertTrue($svc->canScan($officer, ['id' => 1, 'organizer_id' => 2]));   // ditugaskan
        $this->assertFalse($svc->canScan($officer, ['id' => 3, 'organizer_id' => 3]));  // tidak ditugaskan
        $this->assertFalse($svc->canScan(['id' => 3, 'role' => 'organizer'], ['id' => 1, 'organizer_id' => 2]));
        $this->assertFalse($svc->canScan(['id' => 5, 'role' => 'customer'], ['id' => 1, 'organizer_id' => 2]));
    }

    public function testQrImageAndPdfGenerated(): void
    {
        $this->assertStringStartsWith('data:image/png;base64,', service('qrcode')->dataUri('abc'));

        $this->paidBooking();
        $tickets = model(\App\Models\ETicketModel::class)->withDetails()->findAll();
        $pdf = service('eticketPdf')->render($tickets);
        $this->assertStringStartsWith('%PDF', $pdf);
    }
}
