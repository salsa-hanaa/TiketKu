<?php

namespace Tests\Support\Tiketin;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * Base test: migrasi + seed ulang database "tests" di setiap test.
 * User demo: 1 admin, 2 organizer, 3 organizer2, 4 officer, 5 customer (Andi), 6 customer (Siti).
 * Event 1 "Konser" (organizer 2): tiket 1 Early Bird 150rb, 2 Regular 200rb, 3 VIP 250rb (maks 2).
 */
abstract class TiketinTestCase extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = TestSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        config('Tiketin')->webhookSecret = 'test-secret';
        config('Tiketin')->adminFee      = 5000;
        cache()->clean();
    }

    protected function customer(): array
    {
        return ['name' => 'Andi Pratama', 'email' => 'customer@tiketin.test', 'phone' => '081200000005'];
    }

    /** Buat booking lalu tandai lunas, kembalikan booking. */
    protected function paidBooking(array $qty = [3 => 2], int $eventId = 1, int $userId = 5): array
    {
        $booking = service('bookingService')->create($userId, $eventId, $qty, $this->customer());
        $payment = service('paymentService')->create($booking, 'va_bca');
        service('paymentService')->simulate($payment, 'paid');

        return model(\App\Models\BookingModel::class)->find($booking['id']);
    }

    protected function ticketStock(int $id): array
    {
        return $this->db->table('ticket_categories')->where('id', $id)->get()->getRowArray();
    }
}
