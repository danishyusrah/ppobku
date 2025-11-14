<?php

namespace App\Libraries;

require_once ROOTPATH . 'vendor/autoload.php';

use Midtrans\Config;
use Midtrans\Snap;
use Config\ServicesApi; // <-- TAMBAHKAN INI

class MidtransService
{
    public function __construct()
    {
        // --- PERBAIKAN: Menggunakan file Config terpusat ---
        $apiConfig = new ServicesApi();

        if (empty($apiConfig->midtrans_serverKey)) {
            throw new \Exception("Midtrans Server Key tidak ditemukan. Pastikan sudah diatur di file .env dan terbaca oleh Config/ServicesApi.");
        }

        // Set konfigurasi Midtrans
        Config::$serverKey = $apiConfig->midtrans_serverKey;
        Config::$isProduction = $apiConfig->midtrans_isProduction;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Membuat Snap Token untuk transaksi.
     * @param array $transactionDetails Berisi detail transaksi dari controller.
     * @return string Mengembalikan Snap Token jika berhasil.
     * @throws \Exception Jika gagal membuat token, lempar exception dengan pesan error asli.
     */
    public function createSnapToken(array $transactionDetails): string
    {
        $params = [
            'transaction_details' => [
                'order_id' => $transactionDetails['order_id'],
                'gross_amount' => $transactionDetails['gross_amount'],
            ],
            'item_details' => [
                [
                    'id' => $transactionDetails['item_id'],
                    'price' => $transactionDetails['gross_amount'],
                    'quantity' => 1,
                    'name' => $transactionDetails['item_name'],
                ]
            ],
            'customer_details' => [
                'first_name' => $transactionDetails['customer_name'],
                'email' => $transactionDetails['customer_email'],
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return $snapToken;
        } catch (\Exception $e) {
            log_message('error', 'Midtrans Snap Token Exception: ' . $e->getMessage());
            throw $e;
        }
    }
}

