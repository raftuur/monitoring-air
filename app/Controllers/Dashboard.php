<?php

namespace App\Controllers;

use App\Models\SensorDataModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $sensorModel = new SensorDataModel();

        $sensor = $sensorModel
            ->orderBy('id', 'DESC')
            ->first();

        if (!$sensor) {
            $sensor = [
                'level_utama' => 0,
                'level_a'     => 0,
                'level_b'     => 0,

                'flow_a'      => 0,
                'flow_b'      => 0,

                'volume_a'    => 0,
                'volume_b'    => 0,

                'biaya_a'     => 0,
                'biaya_b'     => 0,

                'valve_a'     => 'CLOSE',
                'valve_b'     => 'CLOSE',

                'pump'        => 'OFF',
                'mode'        => 'AUTO'
            ];
        }

        return view('dashboard/index', [
            'title'  => 'Dashboard',
            'sensor' => $sensor
        ]);
    }
}