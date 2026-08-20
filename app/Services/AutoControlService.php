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
                'level_utama_min' => 60,
                'level_utama_max' => 95,

                'level_a_min' => 60,
                'level_a_max' => 95,

                'level_b_min' => 60,
                'level_b_max' => 95,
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

        $minLevel = 60;
        $maxLevel = 95;

        $valveA = $control['valve_a'] ?? 'CLOSE';
        $valveB = $control['valve_b'] ?? 'CLOSE';

        /*
         * POMPA
         *
         * Toren utama rendah  -> pompa ON
         * Toren utama tinggi  -> pompa OFF
         */

        if ($levelUtama < 60) {

            // Toren utama di bawah 60%
            // Pompa mengisi toren utama
            $pump = 'ON';

        } elseif ($levelUtama >= 95) {

            // Toren utama mencapai 95%
            // Pompa dimatikan
            $pump = 'OFF';

        } else {

            // Di antara 60% sampai kurang dari 95%
            // Pertahankan kondisi pompa sebelumnya
            $pump = $control['pump'];
        }

        /*
         * VALVE A & VALVE B
         *
         * Logika distribusi air ke Toren A dan Toren B
         */

        /*
         * Jika Toren Utama di bawah 60%
         * maka distribusi ke Toren A dan B dihentikan.
         */
        if ($levelUtama < 60) {

            // Air utama tidak cukup
            $valveA = 'CLOSE';
            $valveB = 'CLOSE';

        } else {

            /*
             * Jika kedua toren sudah mencapai 95%
             */
            if (
                $levelA >= $maxLevel &&
                $levelB >= $maxLevel
            ) {

                $valveA = 'CLOSE';
                $valveB = 'CLOSE';

            }

            /*
             * Jika hanya Toren A yang masih rendah
             */
            elseif (
                $levelA < $minLevel &&
                $levelB >= $minLevel
            ) {

                $valveA = 'OPEN';
                $valveB = 'CLOSE';

            }

            /*
             * Jika hanya Toren B yang masih rendah
             */
            elseif (
                $levelB < $minLevel &&
                $levelA >= $minLevel
            ) {

                $valveA = 'CLOSE';
                $valveB = 'OPEN';

            }

            /*
             * Jika kedua toren masih di bawah 60%
             */
            elseif (
                $levelA < $minLevel &&
                $levelB < $minLevel
            ) {

                if ($levelA == $levelB) {

                    $valveA = 'OPEN';
                    $valveB = 'OPEN';

                } elseif ($levelA < $levelB) {

                    $valveA = 'OPEN';
                    $valveB = 'CLOSE';

                } else {

                    $valveA = 'CLOSE';
                    $valveB = 'OPEN';

                }
            }

            /*
             * Jika A mencapai 95%
             */
            if ($levelA >= $maxLevel) {
                $valveA = 'CLOSE';
            }

            /*
             * Jika B mencapai 95%
             */
            if ($levelB >= $maxLevel) {
                $valveB = 'CLOSE';
            }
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