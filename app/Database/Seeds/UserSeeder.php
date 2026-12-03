<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now  = date('Y-m-d H:i:s');
        $hash = password_hash('password123', PASSWORD_DEFAULT);
        $rows = [
            [1, 'Super Admin', 'admin@tiketin.test', '081200000001'],
            [2, 'Nusantara Event Organizer', 'organizer@tiketin.test', '081200000002'],
            [2, 'Kampus Kreatif EO', 'organizer2@tiketin.test', '081200000003'],
            [3, 'Budi Petugas', 'officer@tiketin.test', '081200000004'],
            [4, 'Andi Pratama', 'customer@tiketin.test', '081200000005'],
            [4, 'Siti Rahma', 'siti@tiketin.test', '081200000006'],
        ];
        foreach ($rows as [$role, $name, $email, $phone]) {
            $this->db->table('users')->insert([
                'role_id' => $role, 'name' => $name, 'email' => $email, 'password' => $hash,
                'phone' => $phone, 'status' => 'active', 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }
}
