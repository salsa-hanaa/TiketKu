<?php

namespace Tests\Support\Tiketin;

use CodeIgniter\Database\Seeder;

/** Data dasar untuk test: role, user demo, kategori & event (tanpa transaksi). */
class TestSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(\App\Database\Seeds\RoleSeeder::class);
        $this->call(\App\Database\Seeds\UserSeeder::class);
        $this->call(\App\Database\Seeds\EventSeeder::class);
    }
}
