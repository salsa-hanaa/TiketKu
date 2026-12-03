<?php

use Tests\Support\Tiketin\TiketinTestCase;

/**
 * Booking & reservasi stok (PRD 4.4, 8.4).
 *
 * @internal
 */
final class BookingServiceTest extends TiketinTestCase
{
    public function testCreateBookingReservesStockAndSnapshotsPrice(): void
    {
        $b = service('bookingService')->create(5, 1, [3 => 2], $this->customer());

        $this->assertSame('pending', $b['status']);
        $this->assertMatchesRegularExpression('/^TKT-\d{6}-[A-Z0-9]{6}$/', $b['booking_code']);
        $this->assertEquals(505000, $b['total_amount']);
        $this->assertSame(2, (int) $this->ticketStock(3)['reserved_qty']);
        $this->seeInDatabase('booking_items', ['booking_id' => $b['id'], 'ticket_name' => 'VIP', 'unit_price' => 250000, 'quantity' => 2]);

        // Perubahan harga setelahnya tidak mengubah snapshot
        $this->db->table('ticket_categories')->where('id', 3)->update(['price' => 999000]);
        $this->seeInDatabase('booking_items', ['booking_id' => $b['id'], 'unit_price' => 250000]);
    }

    public function testRejectsMoreThanMaxPerOrder(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Maksimal 2');
        service('bookingService')->create(5, 1, [3 => 3], $this->customer());
    }

    public function testRejectsWhenStockInsufficient(): void
    {
        $this->db->table('ticket_categories')->where('id', 3)->update(['quota' => 3, 'sold_qty' => 2]);

        $this->expectException(RuntimeException::class);
        service('bookingService')->create(5, 1, [3 => 2], $this->customer());
    }

    public function testRejectsUnpublishedEvent(): void
    {
        $this->expectException(RuntimeException::class);
        service('bookingService')->create(5, 7, [1 => 1], $this->customer()); // event 7 = pending
    }

    public function testRejectsEmptySelection(): void
    {
        $this->expectExceptionMessage('Pilih minimal 1 tiket');
        service('bookingService')->create(5, 1, [1 => 0], $this->customer());
    }

    public function testCancelReleasesStock(): void
    {
        $b = service('bookingService')->create(5, 1, [1 => 3], $this->customer());
        $this->assertTrue(service('bookingService')->release((int) $b['id'], 'cancelled'));

        $this->assertSame(0, (int) $this->ticketStock(1)['reserved_qty']);
        $this->seeInDatabase('bookings', ['id' => $b['id'], 'status' => 'cancelled']);
        // kedua kali tidak berefek (idempoten)
        $this->assertFalse(service('bookingService')->release((int) $b['id'], 'cancelled'));
        $this->assertSame(0, (int) $this->ticketStock(1)['reserved_qty']);
    }

    public function testExpireOverdueBookings(): void
    {
        $b = service('bookingService')->create(5, 1, [2 => 2], $this->customer());
        $this->db->table('bookings')->where('id', $b['id'])->update(['expired_at' => date('Y-m-d H:i:s', time() - 60)]);

        $this->assertSame(1, service('bookingService')->expireOverdue());
        $this->seeInDatabase('bookings', ['id' => $b['id'], 'status' => 'expired']);
        $this->assertSame(0, (int) $this->ticketStock(2)['reserved_qty']);
    }

    public function testStockNeverOversold(): void
    {
        $this->db->table('ticket_categories')->where('id', 3)->update(['quota' => 3]);
        $svc = service('bookingService');
        $ok  = 0;
        for ($i = 0; $i < 5; $i++) {
            try {
                $svc->create(5, 1, [3 => 1], $this->customer());
                $ok++;
            } catch (RuntimeException) {
            }
        }
        $this->assertSame(3, $ok);
        $this->assertSame(3, (int) $this->ticketStock(3)['reserved_qty']);
    }
}
