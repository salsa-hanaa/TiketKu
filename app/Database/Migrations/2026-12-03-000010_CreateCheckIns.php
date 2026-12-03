<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCheckIns extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'e_ticket_id'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'event_id'     => ['type' => 'INT', 'unsigned' => true],
            'officer_id'   => ['type' => 'INT', 'unsigned' => true],
            'scanned_token'=> ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'checkin_time' => ['type' => 'DATETIME'],
            'status'       => ['type' => 'ENUM', 'constraint' => ['success', 'rejected'], 'default' => 'success'],
            'message'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('e_ticket_id');
        $this->forge->addKey(['event_id', 'status']);
        $this->forge->addForeignKey('e_ticket_id', 'e_tickets', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('check_ins', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('check_ins', true);
    }
}
