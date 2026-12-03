<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('roles')->insertBatch([
            ['id' => 1, 'role_name' => 'admin', 'description' => 'Super Admin - akses penuh', 'created_at' => $now],
            ['id' => 2, 'role_name' => 'organizer', 'description' => 'Event Organizer - kelola acara miliknya', 'created_at' => $now],
            ['id' => 3, 'role_name' => 'officer', 'description' => 'Ticket Officer - validasi QR / check-in', 'created_at' => $now],
            ['id' => 4, 'role_name' => 'customer', 'description' => 'Customer - pesan & bayar tiket', 'created_at' => $now],
        ]);
    }
}
