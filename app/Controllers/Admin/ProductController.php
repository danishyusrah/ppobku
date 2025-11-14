<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\DigiflazzService;
use App\Models\ProductModel;
use App\Models\SettingModel;

class ProductController extends BaseController
{
    /**
     * Menampilkan halaman daftar produk.
     */
    public function index()
    {
        $productModel = new ProductModel();
        $settingModel = new SettingModel();

        $profitMargin = $settingModel->where('setting_key', 'profit_margin')->first();

        $data = [
            'title'        => 'Manajemen Produk',
            'products'     => $productModel->orderBy('category', 'ASC')->findAll(),
            'profit_margin' => $profitMargin->setting_value ?? 1000,
        ];

        return view('admin/products/index', $data);
    }

    /**
     * Menampilkan form untuk mengedit produk.
     * @param int $id ID Produk
     */
    public function edit($id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (!$product) {
            return redirect()->to(site_url('admin/products'))->with('error', 'Produk tidak ditemukan.');
        }

        $data = [
            'title'   => 'Edit Produk',
            'product' => $product,
        ];

        return view('admin/products/edit', $data);
    }

    /**
     * Memproses pembaruan data produk.
     * @param int $id ID Produk
     */
    public function update($id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (!$product) {
            return redirect()->to(site_url('admin/products'))->with('error', 'Produk tidak ditemukan.');
        }

        $rules = [
            'selling_price' => 'required|numeric',
            'is_active'     => 'required|in_list[0,1]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dataToUpdate = [
            'selling_price' => $this->request->getPost('selling_price'),
            'is_active'     => $this->request->getPost('is_active'),
        ];

        if ($productModel->update($id, $dataToUpdate)) {
            return redirect()->to(site_url('admin/products'))->with('success', 'Produk berhasil diperbarui.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui produk.');
        }
    }


    /**
     * Mengambil data dari Digiflazz dan menyimpannya ke database.
     */
    public function sync()
    {
        $digiflazzService = new DigiflazzService();
        $productModel = new ProductModel();
        $settingModel = new SettingModel();

        $profitMarginSetting = $settingModel->where('setting_key', 'profit_margin')->first();
        $profitMargin = $profitMarginSetting->setting_value ?? 1000;

        $productsFromApi = $digiflazzService->getProductList();

        if (is_null($productsFromApi) || empty($productsFromApi)) {
            return redirect()->back()->with('error', 'Gagal mengambil data dari Digiflazz atau tidak ada produk yang diterima. Cek log untuk detail.');
        }

        // Ambil semua produk yang ada di DB untuk pemeriksaan yang efisien dan case-insensitive
        $existingDbProducts = $productModel->select('id, product_sku')->findAll();
        $skuMap = [];
        foreach ($existingDbProducts as $p) {
            $skuMap[strtolower($p->product_sku)] = $p->id;
        }

        $successCount = 0;
        $processedCount = 0;

        foreach ($productsFromApi as $product) {
            $sku = isset($product->buyer_sku_code) ? trim($product->buyer_sku_code) : '';
            if ($sku === '') {
                continue; // Lewati produk jika SKU kosong
            }
            
            $processedCount++;

            $dataToSave = [
                'product_name'    => $product->product_name,
                'product_sku'     => $sku,
                'category'        => $product->category,
                'brand'           => $product->brand,
                'type'            => $product->type,
                'base_price'      => $product->price,
                'description'     => $product->desc,
                'is_active'       => $product->buyer_product_status,
                'stock'           => $product->stock,
            ];

            // Periksa duplikasi secara case-insensitive menggunakan array
            if (isset($skuMap[strtolower($sku)])) {
                // Produk sudah ada, lakukan update
                $productId = $skuMap[strtolower($sku)];
                if ($productModel->skipValidation(true)->update($productId, $dataToSave)) {
                    $successCount++;
                }
            } else {
                // Produk baru, lakukan insert
                $dataToSave['selling_price'] = $product->price + $profitMargin; // Harga jual default
                if ($productModel->skipValidation(true)->insert($dataToSave)) {
                    $newId = $productModel->getInsertID();
                    // Tambahkan SKU baru ke map agar tidak dianggap duplikat di iterasi berikutnya
                    $skuMap[strtolower($sku)] = $newId; 
                    $successCount++;
                }
            }
        }
        
        return redirect()->to(site_url('admin/products'))->with('success', "$successCount dari $processedCount produk berhasil diproses dan disinkronkan.");
    }

    /**
     * Menghapus semua produk dari database.
     */
    public function deleteAll()
    {
        $productModel = new ProductModel();
        $db = \Config\Database::connect();

        // Nonaktifkan foreign key checks
        $db->query('SET FOREIGN_KEY_CHECKS=0');

        // Hapus semua data di tabel produk
        if ($productModel->truncate()) {
            // Aktifkan kembali foreign key checks
            $db->query('SET FOREIGN_KEY_CHECKS=1');
            return redirect()->to(site_url('admin/products'))->with('success', 'Semua produk berhasil dihapus.');
        } else {
            // Pastikan foreign key checks selalu diaktifkan kembali, bahkan jika gagal
            $db->query('SET FOREIGN_KEY_CHECKS=1');
            return redirect()->to(site_url('admin/products'))->with('error', 'Gagal menghapus produk.');
        }
    }
}

