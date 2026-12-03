<?php

use App\Models\TicketCategoryModel;
use App\Services\BookingService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Unit test perhitungan harga (PRD 11.1) & stok (PRD 8.4) - tanpa database.
 *
 * @internal
 */
final class PriceAndStockTest extends CIUnitTestCase
{
    public function testTotalMatchesPrdExample(): void
    {
        // VIP Rp250.000 x 2 + admin Rp5.000 - diskon Rp0 = Rp505.000
        $r = (new BookingService())->calculate([['price' => 250000, 'quantity' => 2]], 5000, 0);

        $this->assertSame(500000.0, $r['subtotal']);
        $this->assertSame(505000.0, $r['total']);
    }

    public function testTotalWithMultipleLinesAndDiscount(): void
    {
        $r = (new BookingService())->calculate([
            ['price' => 150000, 'quantity' => 1],
            ['price' => 200000, 'quantity' => 3],
        ], 5000, 25000);

        $this->assertSame(750000.0, $r['subtotal']);
        $this->assertSame(730000.0, $r['total']);
    }

    public function testTotalNeverNegative(): void
    {
        $r = (new BookingService())->calculate([['price' => 0, 'quantity' => 1]], 0, 10000);
        $this->assertSame(0.0, (float) $r['total']);
    }

    public function testAvailableStockFormula(): void
    {
        $this->assertSame(55, TicketCategoryModel::available(['quota' => 100, 'reserved_qty' => 15, 'sold_qty' => 30]));
        $this->assertSame(0, TicketCategoryModel::available(['quota' => 10, 'reserved_qty' => 5, 'sold_qty' => 8]));
    }

    public function testSaleState(): void
    {
        $base = ['status' => 'active', 'quota' => 10, 'reserved_qty' => 0, 'sold_qty' => 0,
            'sale_start' => date('Y-m-d H:i:s', strtotime('-1 day')), 'sale_end' => date('Y-m-d H:i:s', strtotime('+1 day'))];

        $this->assertSame('onsale', TicketCategoryModel::saleState($base));
        $this->assertSame('soldout', TicketCategoryModel::saleState(['sold_qty' => 10] + $base));
        $this->assertSame('inactive', TicketCategoryModel::saleState(['status' => 'inactive'] + $base));
        $this->assertSame('upcoming', TicketCategoryModel::saleState(['sale_start' => date('Y-m-d H:i:s', strtotime('+1 hour'))] + $base));
        $this->assertSame('ended', TicketCategoryModel::saleState(['sale_end' => date('Y-m-d H:i:s', strtotime('-1 hour'))] + $base));
    }
}
