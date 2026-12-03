<?php

use Tests\Support\Tiketin\TiketinTestCase;

/**
 * Rekap laporan (PRD 4.8).
 *
 * @internal
 */
final class ReportServiceTest extends TiketinTestCase
{
    public function testSalesTotalsAndScope(): void
    {
        $this->paidBooking([3 => 2]);           // 505.000, event 1 (organizer 2)
        $this->paidBooking([6 => 1], 3, 6);     // 50.000 + 5.000, event 3 (organizer 3)

        $admin = service('reportService')->build('sales', [], ['id' => 1, 'role' => 'admin']);
        $this->assertCount(2, $admin['rows']);
        $this->assertEquals(560000, $admin['totals'][7]);

        $org = service('reportService')->build('sales', [], ['id' => 2, 'role' => 'organizer']);
        $this->assertCount(1, $org['rows']);
        $this->assertEquals(505000, $org['totals'][7]);
    }

    public function testAttendanceRecap(): void
    {
        $this->paidBooking([2 => 3]);
        $token = $this->db->table('e_tickets')->get()->getRowArray()['qr_token'];
        service('ticketService')->checkIn($token, 1, 4);

        $r = service('reportService')->build('attendance', ['event_id' => 1], ['id' => 1, 'role' => 'admin']);
        $this->assertSame([3, 1, 2], array_slice($r['rows'][0], 2, 3));
    }

    public function testExports(): void
    {
        $this->paidBooking();
        $svc = service('reportService');
        $rep = $svc->build('revenue', [], ['id' => 1, 'role' => 'admin']);
        $this->assertStringStartsWith('%PDF', $svc->toPdf($rep, []));
        $this->assertStringStartsWith('PK', $svc->toExcel($rep, []));
    }
}
