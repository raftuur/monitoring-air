<?php

namespace App\Controllers;

use App\Models\SensorDataModel;

class Monitoring extends BaseController
{
    public function index()
    {
        $sensorModel = new SensorDataModel();

        // Ambil 10 data monitoring terbaru
        $monitoringData = $sensorModel
            ->orderBy('id', 'DESC')
            ->findAll(10);

        // Data terbaru untuk card monitoring
        $sensor = $monitoringData[0] ?? [
            'level_utama' => 0,
            'level_a'     => 0,
            'level_b'     => 0,

            'flow_a'      => 0,
            'flow_b'      => 0,

            'volume_a'    => 0,
            'volume_b'    => 0,

            'valve_a'     => 'CLOSE',
            'valve_b'     => 'CLOSE',

            'pump'        => 'OFF',
            'mode'        => 'AUTO',

            'created_at'  => null,
        ];

        return view('monitoring/index', [
            'title'          => 'Monitoring Sensor',
            'sensor'         => $sensor,
            'monitoringData' => $monitoringData
        ]);
    }
}