<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookingItems extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'booking_id'         => ['type' => 'INT', 'unsigned' => true],
            'ticket_category_id' => ['type' => 'INT', 'unsigned' => true],
            'ticket_name'        => ['type' => 'VARCHAR', 'constraint' => 100, 'comment' => 'snapshot nama kategori'],
            'quantity'           => ['type' => 'INT', 'unsigned' => true],
            'unit_price'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'comment' => 'snapshot harga'],
            'subtotal'           => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'attendees'          => ['type' => 'TEXT', 'null' => true, 'comment' => 'JSON data peserta'],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('booking_id');
        $this->forge->addKey('ticket_category_id');
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('ticket_category_id', 'ticket_categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('booking_items', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('booking_items', true);
    }
}
