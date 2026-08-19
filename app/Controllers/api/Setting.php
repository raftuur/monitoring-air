<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Setting extends BaseController
{
    public function update()
    {
        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->response
                ->setJSON([
                    'success' => false,
                    'message' => 'Data JSON tidak ditemukan'
                ])
                ->setStatusCode(400);
        }

        $settingModel = new SettingModel();

        $setting = $settingModel
            ->orderBy('id', 'ASC')
            ->first();

        $settingData = [
            'level_utama_min' => $data['level_utama_min'] ?? 30,
            'level_utama_max' => $data['level_utama_max'] ?? 100,

            'level_a_min' => $data['level_a_min'] ?? 30,
            'level_a_max' => $data['level_a_max'] ?? 100,

            'level_b_min' => $data['level_b_min'] ?? 30,
            'level_b_max' => $data['level_b_max'] ?? 100,

            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($setting) {

            $settingModel->update(
                $setting['id'],
                $settingData
            );

        } else {

            $settingData['created_at'] = date('Y-m-d H:i:s');

            $settingModel->insert($settingData);
        }

        $updatedSetting = $settingModel
            ->orderBy('id', 'ASC')
            ->first();

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pengaturan berhasil disimpan',
            'data'    => $updatedSetting
        ]);
    }
}