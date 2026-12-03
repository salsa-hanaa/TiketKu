<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Kedaluwarsakan booking pending yang melewati batas waktu & lepaskan stok.
 * Cron (tiap menit):  * * * * * cd /path/tiketin && php spark bookings:expire >> /dev/null 2>&1
 */
class ExpireBookings extends BaseCommand
{
    protected $group       = 'Tiketin';
    protected $name        = 'bookings:expire';
    protected $description = 'Membatalkan booking kedaluwarsa dan mengembalikan stok tiket.';

    public function run(array $params)
    {
        $n = service('bookingService')->expireOverdue();
        CLI::write("{$n} booking kedaluwarsa diproses.", 'green');
    }
}
