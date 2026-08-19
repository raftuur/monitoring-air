<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SensorDataModel;

class Monitoring extends BaseController
{
    public function index()
    {
        $period = $this->request->getGet('period') ?? 'today';
        $sensor = $this->request->getGet('sensor') ?? 'all';

        $sensorModel = new SensorDataModel();

        /*
         * Filter berdasarkan periode
         */
        switch ($period) {

            case '7days':

                $startDate = date(
                    'Y-m-d H:i:s',
                    strtotime('-7 days')
                );

                $sensorModel->where('created_at >=', $startDate);

                break;

            case '30days':

                $startDate = date(
                    'Y-m-d H:i:s',
                    strtotime('-30 days')
                );

                $sensorModel->where('created_at >=', $startDate);

                break;

            case 'all':

                // Tidak menggunakan filter tanggal
                break;

            case 'today':

            default:

                $startDate = date('Y-m-d 00:00:00');

                $sensorModel->where('created_at >=', $startDate);

                break;
        }

        /*
         * Filter berdasarkan sensor
         *
         * Filter ini menentukan data yang ditampilkan
         * pada tabel monitoring.
         */
        switch ($sensor) {

            case 'utama':
                $sensorModel
                    ->select('id, level_utama, created_at');
                break;

            case 'a':
                $sensorModel
                    ->select('id, level_a, created_at');
                break;

            case 'b':
                $sensorModel
                    ->select('id, level_b, created_at');
                break;

            case 'flow_a':
                $sensorModel
                    ->select('id, flow_a, created_at');
                break;

            case 'flow_b':
                $sensorModel
                    ->select('id, flow_b, created_at');
                break;

            case 'all':
            default:
                // Tampilkan semua data
                break;
        }

        /*
         * Ambil data monitoring
         */
        $data = $sensorModel
            ->orderBy('id', 'DESC')
            ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'period'  => $period,
            'sensor'  => $sensor,
            'total'   => count($data),
            'data'    => $data
        ]);
    }
}