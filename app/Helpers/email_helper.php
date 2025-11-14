<?php

use App\Models\TransactionModel;
use App\Models\UserModel;
use App\Models\ProductModel;

if (!function_exists('send_notification_email')) {
    /**
     * Mengirim email notifikasi terkait status transaksi.
     *
     * @param int    $transactionId ID Transaksi
     * @param string $type          Jenis notifikasi ('new_order', 'completed', 'failed')
     */
    function send_notification_email(int $transactionId)
    {
        $transactionModel = new TransactionModel();
        $userModel = new UserModel();
        $productModel = new ProductModel();

        $transaction = $transactionModel->find($transactionId);
        if (!$transaction) {
            log_message('error', 'Gagal kirim email: Transaksi ID ' . $transactionId . ' tidak ditemukan.');
            return;
        }

        $user = $userModel->find($transaction->user_id);
        $product = $productModel->find($transaction->product_id);
        $adminEmail = env('app.adminEmail');
        $email = \Config\Services::email();

        // Tentukan subjek dan judul berdasarkan status
        $subject = '';
        $title = '';

        switch ($transaction->status) {
            case 'pending':
            case 'processing':
                $subject = "Pesanan Baru #{$transaction->order_id}";
                $title = 'Pesanan Baru Diterima';
                break;
            case 'completed':
            case 'success':
                $subject = "Pesanan #{$transaction->order_id} Selesai";
                $title = 'Pesanan Anda Telah Selesai';
                break;
            case 'failed':
            case 'refunded':
                $subject = "Pesanan #{$transaction->order_id} Gagal";
                $title = 'Pesanan Anda Gagal Diproses';
                break;
            default:
                return; // Jangan kirim email jika status tidak dikenali
        }

        $emailData = [
            'transaction' => $transaction,
            'user'        => $user,
            'product'     => $product,
            'title'       => $title,
        ];

        // Kirim email ke Pengguna
        $email->setTo($user->email);
        $email->setSubject($subject);
        $email->setMessage(view('emails/order_notification', $emailData));

        if (!$email->send()) {
            log_message('error', 'Gagal mengirim email notifikasi ke pengguna: ' . $email->printDebugger(['headers']));
        }

        // Kirim email ke Admin, hanya untuk pesanan baru
        if ($adminEmail && ($transaction->status === 'pending' || $transaction->status === 'processing')) {
            $email->clear();
            $email->setTo($adminEmail);
            $email->setSubject("Notifikasi Pesanan Baru #{$transaction->order_id}");
            $email->setMessage(view('emails/order_notification', array_merge($emailData, ['title' => 'Ada Pesanan Baru'])));
            
            if (!$email->send()) {
                log_message('error', 'Gagal mengirim email notifikasi ke admin: ' . $email->printDebugger(['headers']));
            }
        }
    }
}
