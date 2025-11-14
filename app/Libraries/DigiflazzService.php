<?php

namespace App\Libraries;

use Config\ServicesApi;
use Gonon\Digiflazz\Digiflazz;
use Gonon\Digiflazz\PriceList;
use Gonon\Digiflazz\Transaction;
use Gonon\Digiflazz\Exceptions\ApiException;

class DigiflazzService
{
    public function __construct()
    {
        $apiConfig = new ServicesApi();

        if (empty($apiConfig->digiflazz_username) || empty($apiConfig->digiflazz_apiKey)) {
            throw new \Exception("Kredensial Digiflazz tidak ditemukan.");
        }
        
        // --- PERBAIKAN: Menentukan mode produksi dari config ---
        // Jika digiflazz.testing = true di .env, maka $isProduction = false.
        $isProduction = !$apiConfig->digiflazz_testing;
        
        // Inisialisasi library eksternal dengan kredensial DAN mode yang benar
        Digiflazz::initDigiflazz($apiConfig->digiflazz_username, $apiConfig->digiflazz_apiKey, $isProduction);
    }

    /**
     * Mengambil daftar produk menggunakan library.
     */
    public function getProductList()
    {
        try {
            // Library ini secara default memanggil endpoint 'prepaid'
            return PriceList::getPrePaid();
        } catch (ApiException $e) {
            log_message('error', 'Digiflazz Library Exception (getProductList): ' . $e->getMessage());
            return null;
        } catch (\Exception $e) {
            log_message('error', 'General Exception in DigiflazzService (getProductList): ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Mengirimkan top-up menggunakan library.
     */
    public function topUp(string $orderId, string $productSku, string $customerNo)
    {
        $params = [
            'buyer_sku_code' => $productSku,
            'customer_no'    => $customerNo,
            'ref_id'         => $orderId,
        ];
        
        // Log payload yang akan dikirim untuk debugging
        log_message('info', '[Digiflazz Library] Payload to be sent: ' . json_encode($params));

        try {
            // --- PERBAIKAN: Langsung kembalikan response dari library ---
            // Library `nurfaizfy/digiflazz-php-library` sudah mengembalikan object `data` dari response API.
            // Tidak perlu dibungkus lagi dalam object `data` tambahan.
            return Transaction::createTransaction($params);

        } catch (ApiException $e) {
            log_message('error', 'Digiflazz Library Exception (topUp): ' . $e->getMessage() . ' | Code: ' . $e->getErrorCode());
            // Buat object error yang konsisten untuk ditangani di controller
            return (object)[
                'status' => 'Gagal',
                'message' => $e->getMessage(),
            ];
        } catch (\Exception $e) {
            log_message('error', 'General Exception in DigiflazzService (topUp): ' . $e->getMessage());
            return null;
        }
    }
}
