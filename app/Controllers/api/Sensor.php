<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SensorDataModel;
use App\Services\AutoControlService;

class Sensor extends BaseController
{
    /*
     * GET /api/sensor
     *
     * Mengambil data sensor terbaru.
     */
    public function index()
    {
        $sensorModel = new SensorDataModel();

        $sensor = $sensorModel
            ->orderBy('id', 'DESC')
            ->first();

        if (!$sensor) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Belum ada data sensor'
            ])->setStatusCode(404);
        }

        return $this->response->setJSON([
            'success' => true,
            'data'    => $sensor
        ]);
    }


    /*
     * POST /api/sensor
     *
     * Menerima data simulator/sensor.
     */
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

            /*
             * Nilai aktuator akan diperbarui
             * berdasarkan hasil AutoControlService.
             */
            'valve_a'     => 'CLOSE',
            'valve_b'     => 'CLOSE',
            'pump'        => 'OFF',

            'mode'        => strtoupper(
                $data['mode'] ?? 'AUTO'
            ),

            'created_at'  => date('Y-m-d H:i:s'),
        ];


        /*
         * Insert data sensor
         */
        $sensorId = $sensorModel->insert(
            $sensorData
        );


        if (!$sensorId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menyimpan data sensor'
            ])->setStatusCode(500);
        }


        /*
         * Proses kontrol otomatis
         */
        $autoControlService =
            new AutoControlService();

        $control =
            $autoControlService->processAuto(
                $sensorData
            );


        /*
         * Sinkronkan hasil kontrol
         * dengan data sensor
         */
        if ($control) {

            $sensorUpdate = [
                'valve_a' =>
                    $control['valve_a'] ?? 'CLOSE',

                'valve_b' =>
                    $control['valve_b'] ?? 'CLOSE',

                'pump' =>
                    $control['pump'] ?? 'OFF',

                'mode' =>
                    $control['mode'] ?? 'AUTO',

                'updated_at' =>
                    date('Y-m-d H:i:s'),
            ];

            $sensorModel->update(
                $sensorId,
                $sensorUpdate
            );


            /*
             * Ambil kembali data sensor
             */
            $sensorData =
                $sensorModel->find($sensorId);
        }


        return $this->response->setJSON([
            'success' => true,

            'message' =>
                'Data sensor berhasil disimpan',

            'data' =>
                $sensorData,

            'control' =>
                $control
        ]);
    }
}