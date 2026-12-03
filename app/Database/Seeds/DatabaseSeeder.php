<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data awal + data demo. Jalankan: php spark db:seed DatabaseSeeder
 * Semua akun demo memakai password: password123
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call('RoleSeeder');
        $this->call('UserSeeder');
        $this->call('EventSeeder');
        $this->call('DemoTransactionSeeder');
    }
}
