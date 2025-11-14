<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class SettingController extends BaseController
{
    /**
     * Memproses pembaruan pengaturan.
     * Menggunakan logika "upsert" (update or insert).
     */
    public function update()
    {
        $settingModel = new SettingModel();

        $key = $this->request->getPost('setting_key');
        $value = $this->request->getPost('setting_value');

        // Validasi sederhana
        if (empty($key)) {
            return redirect()->back()->with('error', 'Kunci pengaturan tidak valid.');
        }

        // Cari pengaturan yang ada
        $existingSetting = $settingModel->where('setting_key', $key)->first();

        if ($existingSetting) {
            // Jika ada, update nilainya
            $settingModel->update($existingSetting->id, ['setting_value' => $value]);
        } else {
            // Jika tidak ada, buat entri baru
            $settingModel->insert([
                'setting_key'   => $key,
                'setting_value' => $value,
            ]);
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
