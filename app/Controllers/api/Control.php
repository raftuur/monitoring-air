<?php

namespace App\Controllers\Api;

use App\Models\ControlModel;
use CodeIgniter\RESTful\ResourceController;

class Control extends ResourceController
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

        return $this->respond([
            'success' => true,
            'data'    => $control
        ]);
    }

    public function update($id = null)
    {
        $controlModel = new ControlModel();

        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->respond([
                'success' => false,
                'message' => 'Data JSON tidak ditemukan'
            ], 400);
        }

        $allowed = [
            'mode',
            'pump',
            'valve_a',
            'valve_b'
        ];

        $updateData = [];

        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = strtoupper($data[$field]);
            }
        }

        if (empty($updateData)) {
            return $this->respond([
                'success' => false,
                'message' => 'Tidak ada data yang diperbarui'
            ], 400);
        }

        if (
            isset($updateData['mode']) &&
            !in_array($updateData['mode'], ['AUTO', 'MANUAL'])
        ) {
            return $this->respond([
                'success' => false,
                'message' => 'Mode harus AUTO atau MANUAL'
            ], 400);
        }

        if (
            isset($updateData['pump']) &&
            !in_array($updateData['pump'], ['ON', 'OFF'])
        ) {
            return $this->respond([
                'success' => false,
                'message' => 'Pump harus ON atau OFF'
            ], 400);
        }

        if (
            isset($updateData['valve_a']) &&
            !in_array($updateData['valve_a'], ['OPEN', 'CLOSE'])
        ) {
            return $this->respond([
                'success' => false,
                'message' => 'Valve A harus OPEN atau CLOSE'
            ], 400);
        }

        if (
            isset($updateData['valve_b']) &&
            !in_array($updateData['valve_b'], ['OPEN', 'CLOSE'])
        ) {
            return $this->respond([
                'success' => false,
                'message' => 'Valve B harus OPEN atau CLOSE'
            ], 400);
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');

        $control = $controlModel
            ->orderBy('id', 'DESC')
            ->first();

        if ($control) {

            $controlModel->update(
                $control['id'],
                $updateData
            );

            $controlId = $control['id'];

        } else {

            $updateData['created_at'] = date('Y-m-d H:i:s');

            $controlId = $controlModel->insert(
                $updateData
            );
        }

        $result = $controlModel->find($controlId);

        return $this->respond([
            'success' => true,
            'message' => 'Control berhasil diperbarui',
            'data'    => $result
        ]);
    }
}