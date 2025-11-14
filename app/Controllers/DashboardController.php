<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\UserModel; // Tambahkan ini

class DashboardController extends BaseController
{
    /**
     * Menampilkan halaman dashboard utama pengguna.
     */
    public function index()
    {
        $userModel = new UserModel();
        $user = $userModel->find(session()->get('user_id'));

        $data = [
            'name' => session()->get('name'),
            'balance' => $user->balance ?? 0
        ];
        return view('dashboard/index', $data);
    }

    /**
     * Menampilkan halaman riwayat transaksi pengguna.
     */
    public function history()
    {
        $transactionModel = new TransactionModel();
        $userId = session()->get('user_id');

        // Menggunakan fungsi findWithDetails() yang sudah kita buat di TransactionModel
        // untuk mengambil data transaksi beserta nama produk.
        $data['transactions'] = $transactionModel->findWithDetails($userId);
        
        $data['title'] = 'Riwayat Transaksi';

        return view('dashboard/history', $data);
    }
}
