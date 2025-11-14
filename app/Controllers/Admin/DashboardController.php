<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    /**
     * Menampilkan halaman dashboard utama admin dengan data analitik.
     */
    public function index()
    {
        $userModel = new UserModel();
        $transactionModel = new TransactionModel();

        // 1. Menghitung total pengguna
        $totalUsers = $userModel->countAllResults();

        // 2. Menghitung total transaksi yang berhasil (completed)
        $successfulTransactions = $transactionModel->where('status', 'completed')->countAllResults();

        // 3. Menghitung total pendapatan hari ini dari transaksi yang berhasil
        $todayRevenue = $transactionModel
            ->selectSum('total_price')
            ->where('status', 'completed')
            ->where('DATE(created_at)', date('Y-m-d'))
            ->first()->total_price ?? 0;

        $data = [
            'name' => session()->get('name'),
            'totalUsers' => $totalUsers,
            'successfulTransactions' => $successfulTransactions,
            'todayRevenue' => $todayRevenue,
        ];

        return view('admin/dashboard/index', $data);
    }
}

