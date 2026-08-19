<?php

namespace App\Controllers;

use App\Models\SettingModel;

class Setting extends BaseController
{
    public function index()
    {
        $settingModel = new SettingModel();

        $setting = $settingModel
            ->orderBy('id', 'ASC')
            ->first();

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

        return view('setting/index', [
            'title'   => 'Pengaturan Sistem',
            'setting' => $setting
        ]);
    }
}