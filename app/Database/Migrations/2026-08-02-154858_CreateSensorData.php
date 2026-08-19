<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSensorData extends Migration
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

            // Level air masing-masing toren (%)
            'level_utama' => [
                'type'       => 'FLOAT',
                'null'       => false,
            ],

            'level_a' => [
                'type'       => 'FLOAT',
                'null'       => false,
            ],

            'level_b' => [
                'type'       => 'FLOAT',
                'null'       => false,
            ],

            // Flow sensor YF-S201 (L/min)
            'flow_a' => [
                'type'       => 'FLOAT',
                'null'       => false,
            ],

            'flow_b' => [
                'type'       => 'FLOAT',
                'null'       => false,
            ],

            // Jumlah air yang keluar (liter)
            'volume_a' => [
                'type'       => 'FLOAT',
                'default'    => 0,
            ],

            'volume_b' => [
                'type'       => 'FLOAT',
                'default'    => 0,
            ],

            // Biaya air
            'biaya_a' => [
                'type'       => 'INT',
                'default'    => 0,
            ],

            'biaya_b' => [
                'type'       => 'INT',
                'default'    => 0,
            ],

            // Status solenoid valve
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

            // Status pompa toren utama
            'pump' => [
                'type'       => 'ENUM',
                'constraint' => ['ON', 'OFF'],
                'default'    => 'OFF',
            ],

            // Mode sistem
            'mode' => [
                'type'       => 'ENUM',
                'constraint' => ['AUTO', 'MANUAL'],
                'default'    => 'AUTO',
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

        $this->forge->createTable('sensor_data');
    }

    public function down()
    {
        $this->forge->dropTable('sensor_data');
    }
}