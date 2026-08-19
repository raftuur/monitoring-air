<?php

namespace App\Controllers;

use App\Models\SensorDataModel;
use CodeIgniter\RESTful\ResourceController;

class Api extends ResourceController
{
    public function latest()
    {
        $sensorModel = new SensorDataModel();

        $sensor = $sensorModel
            ->orderBy('id', 'DESC')
            ->first();

        if (!$sensor) {

            return $this->respond([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ]);

        }

        return $this->respond([
            'success' => true,
            'data'    => $sensor
        ]);
    }
}