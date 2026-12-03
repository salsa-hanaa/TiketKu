<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateETickets extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'booking_item_id' => ['type' => 'INT', 'unsigned' => true],
            'ticket_code'     => ['type' => 'VARCHAR', 'constraint' => 30],
            'attendee_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'attendee_email'  => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'qr_token'        => ['type' => 'VARCHAR', 'constraint' => 64],
            'status'          => ['type' => 'ENUM', 'constraint' => ['valid', 'used', 'cancelled'], 'default' => 'valid'],
            'issued_at'       => ['type' => 'DATETIME'],
            'used_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('ticket_code');
        $this->forge->addUniqueKey('qr_token');
        $this->forge->addKey('booking_item_id');
        $this->forge->addForeignKey('booking_item_id', 'booking_items', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('e_tickets', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('e_tickets', true);
    }
}
