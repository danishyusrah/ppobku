<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();

        // Ambil semua kategori unik dari produk yang statusnya aktif
        $data['categories'] = $productModel
            ->select('DISTINCT(category) as category_name')
            ->where('is_active', true)
            ->orderBy('category_name', 'ASC')
            ->findAll();

        
        // Data dummy untuk bagian "Informasi dan Promo"
        $data['promos'] = [
            ['title' => 'Promo Gajian Besar!', 'image' => 'https://s3-ap-southeast-1.amazonaws.com/paxelbucket/revamp/article-J7W6B4M-SJBFRYE-S3M8X1B-8XE2SYW.jpg'],
            ['title' => 'Diskon Kilat 9.9', 'image' => 'https://assets.grab.com/wp-content/uploads/sites/9/2021/09/06131519/1440x700-Blog-Dislat-99-AGS-2021-FINAL.jpg'],
            ['title' => 'Cashback E-Wallet', 'image' => 'https://www.bankbsi.co.id/storage/promos/0gIDY0hqMCmQ3WmZ6CjjzaB8rdIuUP18Ugcz29de.jpg'],
            ['title' => 'Bayar Tagihan Mudah', 'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTkOL3SK1pAJ2890DWSM2RwRXKOKWoMXXIBWw&s'],
        ];
        
        $data['title'] = 'Pulsanya Bang - Nggak Boleh Ngutang Bang';

        return view('home/index', $data);
    }

    /**
     * API endpoint untuk mengambil produk.
     * Menerima 'category' dan (opsional) 'brand' dari query parameter.
     */
    public function productsByCategory()
    {
        // PERBAIKAN: Ambil data dari query parameter URL (?category=...&brand=...)
        $category = $this->request->getGet('category');
        $brand = $this->request->getGet('brand');

        if (!$category) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Nama kategori tidak boleh kosong.']);
        }

        $productModel = new ProductModel();
        
        $builder = $productModel
            ->where('category', $category)
            ->where('is_active', true);

        // Tambahkan filter berdasarkan brand jika ada
        if ($brand) {
            $builder->where('brand', strtoupper($brand));
        }

        $products = $builder->orderBy('base_price', 'ASC')->findAll();

        if (empty($products)) {
            $message = $brand ? "Produk {$category} untuk brand {$brand} tidak ditemukan." : "Produk tidak ditemukan untuk kategori {$category}.";
            return $this->response->setStatusCode(404)->setJSON(['error' => $message]);
        }

        return $this->response->setJSON($products);
    }
}

