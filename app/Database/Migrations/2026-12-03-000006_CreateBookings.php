<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookings extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'booking_code'   => ['type' => 'VARCHAR', 'constraint' => 30],
            'user_id'        => ['type' => 'INT', 'unsigned' => true],
            'event_id'       => ['type' => 'INT', 'unsigned' => true],
            'customer_name'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'customer_email' => ['type' => 'VARCHAR', 'constraint' => 150],
            'customer_phone' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'booking_date'   => ['type' => 'DATETIME'],
            'subtotal'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'admin_fee'      => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'discount'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'total_amount'   => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'status'         => ['type' => 'ENUM', 'constraint' => ['pending', 'paid', 'expired', 'cancelled', 'refunded'], 'default' => 'pending'],
            'expired_at'     => ['type' => 'DATETIME'],
            'paid_at'        => ['type' => 'DATETIME', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('booking_code');
        $this->forge->addKey('user_id');
        $this->forge->addKey('event_id');
        $this->forge->addKey(['status', 'expired_at']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bookings', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('bookings', true);
    }
}
