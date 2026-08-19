<?php

namespace App\Controllers;

use App\Models\ControlModel;

class Control extends BaseController
{
    public function index()
    {
        $controlModel = new ControlModel();

        $control = $controlModel
            ->orderBy('id', 'DESC')
            ->first();

        if (!$control) {
            $control = [
                'mode'    => 'AUTO',
                'pump'    => 'OFF',
                'valve_a' => 'CLOSE',
                'valve_b' => 'CLOSE',
            ];
        }

        return view('control/index', [
            'title'   => 'Control',
            'control' => $control
        ]);
    }
}