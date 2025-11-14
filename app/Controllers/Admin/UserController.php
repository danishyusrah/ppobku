<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    /**
     * Menampilkan halaman daftar semua pengguna.
     */
    public function index()
    {
        $userModel = new UserModel();

        // Ambil semua pengguna kecuali admin yang sedang login
        $adminId = session()->get('user_id');
        
        $data['users'] = $userModel
            ->where('id !=', $adminId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data['title'] = 'Manajemen Pengguna';

        return view('admin/users/index', $data);
    }
}
