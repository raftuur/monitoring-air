<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettings extends Migration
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

            'level_utama_min' => [
                'type'       => 'FLOAT',
                'default'    => 60,
            ],

            'level_utama_max' => [
                'type'       => 'FLOAT',
                'default'    => 95,
            ],

            'level_a_min' => [
                'type'       => 'FLOAT',
                'default'    => 60,
            ],

            'level_a_max' => [
                'type'       => 'FLOAT',
                'default'    => 95,
            ],

            'level_b_min' => [
                'type'       => 'FLOAT',
                'default'    => 60,
            ],

            'level_b_max' => [
                'type'       => 'FLOAT',
                'default'    => 95,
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

        $this->forge->createTable('settings');
    }

    public function down()
    {
        $this->forge->dropTable('settings');
    }
}