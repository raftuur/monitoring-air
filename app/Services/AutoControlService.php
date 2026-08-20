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
            'mode'       => 'AUTO',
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

        /*
         * Ambil pengaturan sistem
         */
        $setting = $this->settingModel
            ->orderBy('id', 'ASC')
            ->first();

        /*
         * Default setting
         */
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

        /*
         * Hanya bekerja pada mode AUTO
         */
        if (($control['mode'] ?? 'AUTO') !== 'AUTO') {
            return $control;
        }

        /*
         * Ambil data sensor
         */
        $levelUtama = (float) ($sensor['level_utama'] ?? 0);
        $levelA     = (float) ($sensor['level_a'] ?? 0);
        $levelB     = (float) ($sensor['level_b'] ?? 0);

        /*
         * Batas sistem
         */
        $minLevel = 60;
        $maxLevel = 95;

        /*
         * Kondisi awal
         */
        $pump = $control['pump'] ?? 'OFF';

        $valveA = 'CLOSE';
        $valveB = 'CLOSE';


        /*
         ============================================================
         * 1. KONTROL POMPA TORAN UTAMA
         ============================================================
         *
         * Toren Utama < 60%
         *      -> Pompa ON
         *
         * Toren Utama >= 95%
         *      -> Pompa OFF
         *
         * Di antara 60% - 94%
         *      -> Pertahankan kondisi sebelumnya
         */

        if ($levelUtama < $minLevel) {

            $pump = 'ON';

        } elseif ($levelUtama >= $maxLevel) {

            $pump = 'OFF';

        } else {

            $pump = $control['pump'] ?? 'OFF';
        }


        /*
         ============================================================
         * 2. DISTRIBUSI AIR KE TOREN A DAN B
         ============================================================
         *
         * Jika Toren Utama < 60%
         *      -> Tidak boleh distribusi
         *
         * Jika Toren Utama >= 60%
         *      -> Distribusi diperbolehkan
         *
         * Sistem menentukan prioritas berdasarkan level A dan B.
         */

        if ($levelUtama < $minLevel) {

            /*
             * Air Toren Utama belum mencukupi.
             * Tutup kedua valve.
             */

            $valveA = 'CLOSE';
            $valveB = 'CLOSE';

        } else {

            /*
             ========================================================
             * KEDUA TOREN SUDAH PENUH
             ========================================================
             */

            if (
                $levelA >= $maxLevel &&
                $levelB >= $maxLevel
            ) {

                $valveA = 'CLOSE';
                $valveB = 'CLOSE';
            }


            /*
             ========================================================
             * A PENUH, B MASIH MEMBUTUHKAN AIR
             ========================================================
             */

            elseif (
                $levelA >= $maxLevel &&
                $levelB < $maxLevel
            ) {

                $valveA = 'CLOSE';
                $valveB = 'OPEN';
            }


            /*
             ========================================================
             * B PENUH, A MASIH MEMBUTUHKAN AIR
             ========================================================
             */

            elseif (
                $levelB >= $maxLevel &&
                $levelA < $maxLevel
            ) {

                $valveA = 'OPEN';
                $valveB = 'CLOSE';
            }


            /*
             ========================================================
             * KEDUA TOREN DI BAWAH 60%
             ========================================================
             */

            elseif (
                $levelA < $minLevel &&
                $levelB < $minLevel
            ) {

                /*
                 * Jika level A lebih rendah
                 * maka A diprioritaskan.
                 */

                if ($levelA < $levelB) {

                    $valveA = 'OPEN';
                    $valveB = 'CLOSE';
                }

                /*
                 * Jika level B lebih rendah
                 * maka B diprioritaskan.
                 */

                elseif ($levelB < $levelA) {

                    $valveA = 'CLOSE';
                    $valveB = 'OPEN';
                }

                /*
                 * Jika level sama
                 * maka kedua valve dibuka.
                 */

                else {

                    $valveA = 'OPEN';
                    $valveB = 'OPEN';
                }
            }


            /*
             ========================================================
             * A DI BAWAH 60%, B SUDAH 60% ATAU LEBIH
             ========================================================
             */

            elseif (
                $levelA < $minLevel &&
                $levelB >= $minLevel
            ) {

                $valveA = 'OPEN';
                $valveB = 'CLOSE';
            }


            /*
             ========================================================
             * B DI BAWAH 60%, A SUDAH 60% ATAU LEBIH
             ========================================================
             */

            elseif (
                $levelB < $minLevel &&
                $levelA >= $minLevel
            ) {

                $valveA = 'CLOSE';
                $valveB = 'OPEN';
            }


            /*
             ========================================================
             * KEDUANYA SUDAH 60% ATAU LEBIH
             ========================================================
             *
             * Tidak ada toren yang berada dalam kondisi prioritas.
             * Valve ditutup sampai ada permintaan berikutnya.
             */

            else {

                $valveA = 'CLOSE';
                $valveB = 'CLOSE';
            }


            /*
             ========================================================
             * PENGAMAN BATAS 95%
             ========================================================
             *
             * Jika salah satu toren mencapai 95%,
             * valve toren tersebut wajib ditutup.
             */

            if ($levelA >= $maxLevel) {
                $valveA = 'CLOSE';
            }

            if ($levelB >= $maxLevel) {
                $valveB = 'CLOSE';
            }
        }


        /*
         ============================================================
         * SIMPAN HASIL KONTROL
         ============================================================
         */

        $updateData = [
            'pump'       => $pump,
            'valve_a'    => $valveA,
            'valve_b'    => $valveB,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        /*
         * Jika data control sudah ada
         */
        if (isset($control['id'])) {

            $this->controlModel->update(
                $control['id'],
                $updateData
            );

            return $this->controlModel->find(
                $control['id']
            );
        }

        /*
         * Jika belum ada data control
         */
        $updateData['mode'] = 'AUTO';
        $updateData['created_at'] = date('Y-m-d H:i:s');

        $id = $this->controlModel->insert(
            $updateData
        );

        return $this->controlModel->find($id);
    }
}