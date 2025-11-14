<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\DigiflazzService;
use App\Libraries\MidtransService;
use App\Models\ProductModel;
use App\Models\TransactionModel;
use App\Models\UserModel;

class TransactionController extends BaseController
{
    public function checkout()
    {
        $validation = $this->validate([
            'product_sku'    => 'required|string',
            'customer_no'    => 'required|string',
            'payment_method' => 'required|in_list[gateway,balance]'
        ]);

        if (!$validation) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON(['status' => 'error', 'message' => $this->validator->getErrors()]);
        }

        if (!session()->get('isLoggedIn')) {
             return $this->response
                ->setStatusCode(401)
                ->setJSON(['status' => 'error', 'message' => 'Anda harus login untuk melakukan transaksi.']);
        }

        $productSku = $this->request->getPost('product_sku');
        $customerNo = $this->request->getPost('customer_no');
        $paymentMethod = $this->request->getPost('payment_method');
        $userId = session()->get('user_id');
        
        $productModel = new ProductModel();
        $userModel = new UserModel();

        $product = $productModel->where('product_sku', $productSku)->first();
        $user = $userModel->find($userId);

        if (!$product) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Produk tidak ditemukan.']);
        }

        $totalPrice = $product->selling_price;
        $orderId = 'PPOB-' . time() . '-' . $userId;
        
        // --- LOGIKA PEMBAYARAN DENGAN SALDO ---
        if ($paymentMethod === 'balance') {
            if ($user->balance < $totalPrice) {
                return $this->response->setStatusCode(402)->setJSON(['status' => 'error', 'message' => 'Saldo Anda tidak mencukupi.']);
            }

            // Kurangi saldo user
            $userModel->updateBalance($userId, -$totalPrice);

            // Buat transaksi di database
            $transactionModel = new TransactionModel();
            $transactionId = $transactionModel->insert([
                'order_id'       => $orderId,
                'user_id'        => $userId,
                'product_id'     => $product->id,
                'customer_no'    => $customerNo,
                'total_price'    => $totalPrice,
                'status'         => 'processing', // Status awal untuk pembayaran saldo
                'payment_method' => 'balance'
            ]);

            // --- PERBAIKAN: Panggil WebhookController untuk memproses pesanan ke Digiflazz ---
            $transaction = $transactionModel->find($transactionId);
            
            // Buat instance baru dari WebhookController dan panggil metodenya
            $webhookController = new \App\Controllers\WebhookController();
            // Panggil metode yang akan kita ubah menjadi 'public'
            $webhookController->handleSuccessfulPayment($transaction, true);


            return $this->response->setJSON(['status' => 'success', 'message' => 'Pembayaran dengan saldo berhasil diproses.']);
        }

        // --- LOGIKA PEMBAYARAN DENGAN GATEWAY (MIDTRANS) ---
        try {
            $transactionModel = new TransactionModel();
            $transactionModel->insert([
                'order_id'      => $orderId,
                'user_id'       => $userId,
                'product_id'    => $product->id,
                'customer_no'   => $customerNo,
                'total_price'   => $totalPrice,
                'status'        => 'pending',
                'payment_method' => 'gateway'
            ]);
            
            $transactionDetails = [
                'order_id'       => $orderId,
                'gross_amount'   => intval(round($totalPrice)),
                'item_id'        => $product->product_sku,
                'item_name'      => $product->product_name,
                'customer_name'  => $user->name,
                'customer_email' => $user->email,
            ];
            
            $midtransService = new MidtransService();
            $snapToken = $midtransService->createSnapToken($transactionDetails);

            return $this->response->setJSON([
                'status'     => 'success',
                'snap_token' => $snapToken,
            ]);

        } catch (\Exception $e) {
            log_message('error', '[TRANSACTION_ERROR] ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error', 
                'message' => 'Terjadi kesalahan internal: ' . $e->getMessage() 
            ]);
        }
    }
}

