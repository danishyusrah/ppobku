<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransactionModel;

class TransactionController extends BaseController
{
    /**
     * Menampilkan halaman daftar semua transaksi.
     */
    public function index()
    {
        $transactionModel = new TransactionModel();

        // Menggunakan fungsi findWithDetails() dari model, tanpa user_id
        // untuk mengambil semua transaksi beserta detailnya.
        // Kita juga menambahkan sorting agar transaksi terbaru muncul di atas.
        $data['transactions'] = $transactionModel
            ->select('transactions.*, users.name as user_name, products.product_name')
            ->join('users', 'users.id = transactions.user_id')
            ->join('products', 'products.id = transactions.product_id')
            ->orderBy('transactions.created_at', 'DESC')
            ->findAll();

        $data['title'] = 'Manajemen Transaksi';

        return view('admin/transactions/index', $data);
    }
}
