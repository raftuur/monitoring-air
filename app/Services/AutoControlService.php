<?php

namespace App\Services;

use App\Models\ControlModel;
use App\Models\SettingModel;

class AutoControlService
{
    protected ControlModel $controlModel;
    protected SettingModel $settingModel;

    public function __construct()
    {
        $this->controlModel = new ControlModel();
        $this->settingModel = new SettingModel();
    }

    public function getLatestControl(): array
    {
        $control = $this->controlModel
            ->orderBy('id', 'DESC')
            ->first();

        if (!$control) {
            return [
                'mode'    => 'AUTO',
                'pump'    => 'OFF',
                'valve_a' => 'CLOSE',
                'valve_b' => 'CLOSE',
            ];
        }

        return $control;
    }

    public function setAuto(): array
    {
        $control = $this->getLatestControl();

        $data = [
            'mode'      => 'AUTO',
            'pump'      => $control['pump'],
            'valve_a'   => $control['valve_a'],
            'valve_b'   => $control['valve_b'],
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if (isset($control['id'])) {

            $this->controlModel->update(
                $control['id'],
                $data
            );

            return $this->controlModel->find($control['id']);
        }

        $data['created_at'] = date('Y-m-d H:i:s');

        $id = $this->controlModel->insert($data);

        return $this->controlModel->find($id);
    }

    public function setManual(): array
    {
        $control = $this->getLatestControl();

        $data = [
            'mode'       => 'MANUAL',
            'pump'       => $control['pump'],
            'valve_a'    => $control['valve_a'],
            'valve_b'    => $control['valve_b'],
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if (isset($control['id'])) {

            $this->controlModel->update(
                $control['id'],
                $data
            );

            return $this->controlModel->find($control['id']);
        }

        $data['created_at'] = date('Y-m-d H:i:s');

        $id = $this->controlModel->insert($data);

        return $this->controlModel->find($id);
    }

    public function processAuto(array $sensor): array
    {
        $control = $this->getLatestControl();

        // Ambil pengaturan sistem
        $setting = $this->settingModel
            ->orderBy('id', 'ASC')
            ->first();

        // Jika belum ada setting
        if (!$setting) {

            $setting = [
                'level_utama_min' => 30,
                'level_utama_max' => 100,

                'level_a_min' => 30,
                'level_a_max' => 100,

                'level_b_min' => 30,
                'level_b_max' => 100,
            ];
        }

        // Hanya bekerja kalau mode sistem AUTO
        if (($control['mode'] ?? 'AUTO') !== 'AUTO') {
            return $control;
        }

        /*
         * Threshold sistem
         *
         * Nilai ini sementara.
         * Nanti kita sesuaikan dengan rancangan alat.
         */

        $levelUtama = (float) ($sensor['level_utama'] ?? 0);
        $levelA     = (float) ($sensor['level_a'] ?? 0);
        $levelB     = (float) ($sensor['level_b'] ?? 0);

        /*
         * POMPA
         *
         * Toren utama rendah  -> pompa ON
         * Toren utama tinggi  -> pompa OFF
         */

        if ($levelUtama <= (float) $setting['level_utama_min']) {

            $pump = 'ON';

        } elseif ($levelUtama >= (float) $setting['level_utama_max']) {

            $pump = 'OFF';

        } else {

            $pump = $control['pump'];
        }

        /*
         * VALVE A
         *
         * Toren A rendah -> Valve A OPEN
         * Toren A tinggi -> Valve A CLOSE
         */

        if ($levelUtama <= (float) $setting['level_utama_min']) {

            // Air Toren Utama tidak cukup
            $valveA = 'CLOSE';

        } elseif ($levelA <= (float) $setting['level_a_min']) {

            // Toren Utama cukup dan Toren A masih rendah
            $valveA = 'OPEN';

        } elseif ($levelA >= (float) $setting['level_a_max']) {

            // Toren A sudah mencapai batas maksimum
            $valveA = 'CLOSE';

        } else {

            $valveA = $control['valve_a'];
        }

        /*
         * VALVE B
         *
         * Toren B rendah -> Valve B OPEN
         * Toren B tinggi -> Valve B CLOSE
         */

        if ($levelUtama <= (float) $setting['level_utama_min']) {

            // Air Toren Utama tidak cukup
            $valveB = 'CLOSE';

        } elseif ($levelB <= (float) $setting['level_b_min']) {

            // Toren Utama cukup dan Toren B masih rendah
            $valveB = 'OPEN';

        } elseif ($levelB >= (float) $setting['level_b_max']) {

            // Toren B sudah mencapai batas maksimum
            $valveB = 'CLOSE';

        } else {

            $valveB = $control['valve_b'];
        }

        $updateData = [
            'pump'       => $pump,
            'valve_a'    => $valveA,
            'valve_b'    => $valveB,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if (isset($control['id'])) {

            $this->controlModel->update(
                $control['id'],
                $updateData
            );

            return $this->controlModel->find($control['id']);
        }

        $updateData['mode'] = 'AUTO';
        $updateData['created_at'] = date('Y-m-d H:i:s');

        $id = $this->controlModel->insert($updateData);

        return $this->controlModel->find($id);
    }
}