<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SensorDataModel;
use App\Services\AutoControlService;

class Sensor extends BaseController
{
    public function store()
    {
        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data JSON tidak ditemukan'
            ])->setStatusCode(400);
        }

        $sensorModel = new SensorDataModel();

        /*
         * Simpan data sensor
         */
        $sensorData = [
            'level_utama' => $data['level_utama'] ?? 0,
            'level_a'     => $data['level_a'] ?? 0,
            'level_b'     => $data['level_b'] ?? 0,

            'flow_a'      => $data['flow_a'] ?? 0,
            'flow_b'      => $data['flow_b'] ?? 0,

            'volume_a'    => $data['volume_a'] ?? 0,
            'volume_b'    => $data['volume_b'] ?? 0,

            'valve_a'     => $data['valve_a'] ?? 'CLOSE',
            'valve_b'     => $data['valve_b'] ?? 'CLOSE',

            'pump'        => $data['pump'] ?? 'OFF',
            'mode'        => $data['mode'] ?? 'AUTO',

            'created_at'  => date('Y-m-d H:i:s'),
        ];

        /*
         * Insert data sensor
         */
        $sensorId = $sensorModel->insert($sensorData);

        /*
         * Proses kontrol otomatis
         */
        $autoControlService = new AutoControlService();

        $control = $autoControlService->processAuto($sensorData);

        /*
         * Sinkronkan hasil kontrol dengan data monitoring
         */
        if ($control) {

            $sensorUpdate = [
                'valve_a' => $control['valve_a'] ?? 'CLOSE',
                'valve_b' => $control['valve_b'] ?? 'CLOSE',
                'pump'    => $control['pump'] ?? 'OFF',
                'mode'    => $control['mode'] ?? 'AUTO',
            ];

            $sensorModel->update(
                $sensorId,
                $sensorUpdate
            );

            /*
             * Ambil kembali data sensor setelah diperbarui
             */
            $sensorData = $sensorModel->find($sensorId);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Data sensor berhasil disimpan',
            'data'    => $sensorData,
            'control' => $control
        ]);
    }
}