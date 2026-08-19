<?php

namespace App\Controllers;

use App\Models\SettingModel;
use App\Models\UserModel;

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

    public function changePassword()
    {
        $userId = session()->get('user_id');

        if (!$userId) {
            return redirect()->to('/login');
        }

        $currentPassword = $this->request->getPost('current_password');
        $newPassword     = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        if (!$currentPassword || !$newPassword || !$confirmPassword) {
            return redirect()->back()
                ->with('password_error', 'Semua kolom password wajib diisi.');
        }

        if (strlen($newPassword) < 6) {
            return redirect()->back()
                ->with('password_error', 'Password baru minimal 6 karakter.');
        }

        if ($newPassword !== $confirmPassword) {
            return redirect()->back()
                ->with('password_error', 'Konfirmasi password tidak cocok.');
        }

        $userModel = new UserModel();

        $user = $userModel->find($userId);

        if (!$user) {
            return redirect()->back()
                ->with('password_error', 'Data pengguna tidak ditemukan.');
        }

        if (!password_verify($currentPassword, $user['password'])) {
            return redirect()->back()
                ->with('password_error', 'Password lama salah.');
        }

        $userModel->update($userId, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);

        return redirect()->back()
            ->with('password_success', 'Password berhasil diubah.');
    }
}