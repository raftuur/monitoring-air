<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateControl extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'mode' => [
                'type'       => 'ENUM',
                'constraint' => ['AUTO', 'MANUAL'],
                'default'    => 'AUTO',
            ],
            'pump' => [
                'type'       => 'ENUM',
                'constraint' => ['ON', 'OFF'],
                'default'    => 'OFF',
            ],
            'valve_a' => [
                'type'       => 'ENUM',
                'constraint' => ['OPEN', 'CLOSE'],
                'default'    => 'CLOSE',
            ],
            'valve_b' => [
                'type'       => 'ENUM',
                'constraint' => ['OPEN', 'CLOSE'],
                'default'    => 'CLOSE',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('control');
    }

    public function down()
    {
        $this->forge->dropTable('control');
    }
}