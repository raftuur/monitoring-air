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
         * Batas sistem sesuai laporan
         */
        $minLevel = 60;
        $maxLevel = 95;

        /*
         * Pertahankan status aktuator sebelumnya
         */
        $pump   = $control['pump'] ?? 'OFF';
        $valveA = $control['valve_a'] ?? 'CLOSE';
        $valveB = $control['valve_b'] ?? 'CLOSE';


        /*
         ============================================================
         * 1. KONTROL POMPA BERDASARKAN TOREN UTAMA
         ============================================================
         *
         * Utama < 60%
         *      -> Pompa ON
         *
         * Utama >= 95%
         *      -> Pompa OFF
         *
         * Utama 60% - <95%
         *      -> Pertahankan status pompa sebelumnya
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
         * 2. KONTROL VALVE
         ============================================================
         *
         * Jika Toren Utama < 60%
         *      -> Kedua valve CLOSE
         *
         * Jika Toren Utama >= 95%
         *      -> Kedua valve CLOSE
         *
         * Jika Toren Utama 60% - <95%
         *      -> Distribusi berdasarkan level Toren A dan B
         */


        /*
         ============================================================
         * TOREN UTAMA RENDAH
         ============================================================
         */

        if ($levelUtama < $minLevel) {

            $valveA = 'CLOSE';
            $valveB = 'CLOSE';
        }


        /*
         ============================================================
         * TOREN UTAMA PENUH
         ============================================================
         */

        elseif ($levelUtama >= $maxLevel) {

            $valveA = 'CLOSE';
            $valveB = 'CLOSE';
        }


        /*
         ============================================================
         * TOREN UTAMA 60% - <95%
         ============================================================
         */

        else {

            /*
             ========================================================
             * 1. KEDUA TOREN DISTRIBUSI DI BAWAH 60%
             * ========================================================
             *
             * Jika berbeda:
             *      -> Prioritaskan level yang lebih rendah
             *
             * Jika sama:
             *      -> Buka kedua valve
             */

            if (
                $levelA < $minLevel &&
                $levelB < $minLevel
            ) {

                /*
                 * Toren A lebih rendah
                 */
                if ($levelA < $levelB) {

                    $valveA = 'OPEN';
                    $valveB = 'CLOSE';
                }

                /*
                 * Toren B lebih rendah
                 */
                elseif ($levelB < $levelA) {

                    $valveA = 'CLOSE';
                    $valveB = 'OPEN';
                }

                /*
                 * Level A dan B sama
                 */
                else {

                    $valveA = 'OPEN';
                    $valveB = 'OPEN';
                }
            }


            /*
             ========================================================
             * 2. HANYA TOREN A DI BAWAH 60%
             * ========================================================
             */

            elseif (
                $levelA < $minLevel &&
                $levelB >= $minLevel &&
                $levelB < $maxLevel
            ) {

                $valveA = 'OPEN';
                $valveB = 'CLOSE';
            }


            /*
             ========================================================
             * 3. HANYA TOREN B DI BAWAH 60%
             * ========================================================
             */

            elseif (
                $levelB < $minLevel &&
                $levelA >= $minLevel &&
                $levelA < $maxLevel
            ) {

                $valveA = 'CLOSE';
                $valveB = 'OPEN';
            }


            /*
             ========================================================
             * 4. TOREN A PENUH, B MASIH RENDAH
             * ========================================================
             *
             * A >=95%
             * B <60%
             *
             * Tutup A, buka B.
             */

            elseif (
                $levelA >= $maxLevel &&
                $levelB < $minLevel
            ) {

                $valveA = 'CLOSE';
                $valveB = 'OPEN';
            }


            /*
             ========================================================
             * 5. TOREN B PENUH, A MASIH RENDAH
             * ========================================================
             *
             * B >=95%
             * A <60%
             *
             * Tutup B, buka A.
             */

            elseif (
                $levelB >= $maxLevel &&
                $levelA < $minLevel
            ) {

                $valveA = 'OPEN';
                $valveB = 'CLOSE';
            }


            /*
             ========================================================
             * 6. TOREN A PENUH, B NORMAL
             * ========================================================
             *
             * A >=95%
             * B 60%-<95%
             *
             * Tidak ada toren yang membutuhkan pengisian.
             */

            elseif (
                $levelA >= $maxLevel &&
                $levelB >= $minLevel &&
                $levelB < $maxLevel
            ) {

                $valveA = 'CLOSE';
                $valveB = 'CLOSE';
            }


            /*
             ========================================================
             * 7. TOREN B PENUH, A NORMAL
             * ========================================================
             *
             * B >=95%
             * A 60%-<95%
             */

            elseif (
                $levelB >= $maxLevel &&
                $levelA >= $minLevel &&
                $levelA < $maxLevel
            ) {

                $valveA = 'CLOSE';
                $valveB = 'CLOSE';
            }


            /*
             ========================================================
             * 8. KEDUA TOREN PENUH
             * ========================================================
             */

            elseif (
                $levelA >= $maxLevel &&
                $levelB >= $maxLevel
            ) {

                $valveA = 'CLOSE';
                $valveB = 'CLOSE';
            }


            /*
             ========================================================
             * 9. KEDUA TOREN NORMAL
             * ========================================================
             *
             * A 60%-<95%
             * B 60%-<95%
             *
             * Tidak ada permintaan pengisian.
             */

            else {

                $valveA = 'CLOSE';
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