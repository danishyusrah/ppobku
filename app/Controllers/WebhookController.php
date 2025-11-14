<?php

// --- PERBAIKAN: Namespace disesuaikan dengan lokasi file ---
namespace App\Controllers;

use App\Libraries\DigiflazzService;
use App\Models\TransactionModel;
use App\Models\ProductModel;
use App\Models\UserModel;
use Midtrans\Config;
use Midtrans\Notification;

class WebhookController extends BaseController
{
    /**
     * Menangani notifikasi pembayaran dari Midtrans.
     */
    public function midtrans()
    {
        log_message('info', 'Midtrans webhook endpoint hit.');

        Config::$serverKey = env('midtrans.serverKey');
        Config::$isProduction = (bool) env('midtrans.isProduction');

        try {
            $notification = new Notification();
        } catch (\Exception $e) {
            log_message('error', 'Midtrans Notification Exception: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'message' => 'Internal Server Error']);
        }

        $transactionStatus = $notification->transaction_status;
        $fraudStatus = $notification->fraud_status;
        $orderId = $notification->order_id;

        log_message('info', "Notification received for Order ID: {$orderId} with status: {$transactionStatus} and fraud status: {$fraudStatus}.");

        $transactionModel = new TransactionModel();
        $transaction = $transactionModel->where('order_id', $orderId)->first();

        if (!$transaction) {
            log_message('error', "Webhook Midtrans: Transaction with Order ID {$orderId} not found.");
            return $this->response->setStatusCode(404, 'Not Found');
        }

        if (in_array($transaction->status, ['completed', 'failed', 'refunded'])) {
            log_message('info', "Webhook Midtrans: Transaction {$orderId} already has a final status, notification ignored.");
            return $this->response->setJSON(['status' => 'ok']);
        }

        if (($transactionStatus == 'capture' || $transactionStatus == 'settlement') && $fraudStatus == 'accept') {
            log_message('info', "Payment success for Order ID: {$orderId}. Handling successful payment...");
            $this->handleSuccessfulPayment($transaction);
        } else if (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $transactionModel->update($transaction->id, ['status' => 'failed']);
            log_message('warning', "Payment failed or expired for Order ID: {$orderId}. Status set to 'failed'.");
        }
        
        return $this->response->setStatusCode(200, 'OK');
    }

    /**
     * PERBAIKAN: Mengubah visibility dari 'private' menjadi 'public'
     * agar bisa dipanggil dari TransactionController.
     */
    public function handleSuccessfulPayment(object $transaction, $isBalancePayment = false)
    {
        $transactionModel = new TransactionModel();
        $productModel = new ProductModel();
        
        if (!$isBalancePayment) {
            $transactionModel->update($transaction->id, ['status' => 'success']);
        }

        log_message('info', "Order ID {$transaction->order_id} status updated to 'success'. Preparing to top up via Digiflazz Library.");

        $product = $productModel->find($transaction->product_id);
        if (!$product) {
            $this->refundBalance($transaction, 'Produk tidak valid saat top-up.');
            return;
        }

        try {
            $digiflazzService = new DigiflazzService();
            $topupResponse = $digiflazzService->topUp($transaction->order_id, $product->product_sku, $transaction->customer_no);

            log_message('info', '[DIGIFLAZZ RESPONSE] Raw Response: ' . json_encode($topupResponse));
            
            $digiflazzMessage = $topupResponse->message ?? 'Gagal melakukan top-up ke Digiflazz.';

            if ($topupResponse && isset($topupResponse->status) && in_array($topupResponse->status, ['Sukses', 'Pending'])) {
                $updateData = [
                    'status' => 'completed',
                    'provider_ref_id' => $topupResponse->ref_id ?? null,
                    'notes' => $digiflazzMessage,
                    'provider_details' => json_encode($topupResponse) // Simpan semua detail sebagai JSON
                ];
                
                $transactionModel->update($transaction->id, $updateData);
                log_message('info', "Top-up success for Order ID {$transaction->order_id}. Status set to 'completed'.");
            } else {
                $this->refundBalance($transaction, $digiflazzMessage);
                log_message('error', "Digiflazz Top-up Failed for Order ID {$transaction->order_id}: {$digiflazzMessage}");
            }
        } catch (\Exception $e) {
            $this->refundBalance($transaction, 'Error saat menghubungi Digiflazz: ' . $e->getMessage());
            log_message('error', "Exception during Digiflazz top up for Order ID {$transaction->order_id}: " . $e->getMessage());
        }
    }

    private function refundBalance(object $transaction, string $reason)
    {
        $userModel = new UserModel();
        $transactionModel = new TransactionModel();

        $user = $userModel->find($transaction->user_id);
        if (!$user) {
            log_message('critical', "Refund failed: User with ID {$transaction->user_id} not found for Order ID {$transaction->order_id}.");
            return;
        }
        
        if ($transaction->payment_method === 'balance' || $transaction->payment_method === 'gateway') {
            $userModel->updateBalance($user->id, (float)$transaction->total_price);
            log_message('info', "Refund successful for user ID {$user->id}. Amount: {$transaction->total_price}. Reason: {$reason}");
        }
        
        $transactionModel->update($transaction->id, [
            'status' => 'refunded',
            'notes'  => 'Transaksi Gagal dan dana dikembalikan: ' . $reason
        ]);
    }
}

