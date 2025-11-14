<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIsActiveToProducts extends Migration
{
    public function up()
    {
        // Periksa apakah kolom 'is_active' sudah ada di tabel 'products'
        if (!$this->db->fieldExists('is_active', 'products')) {
            $fields = [
                'is_active' => [
                    'type'       => 'BOOLEAN',
                    'default'    => true,
                    'after'      => 'selling_price', // Menempatkan kolom setelah 'selling_price'
                    'comment'    => 'Status aktif produk (true/false)'
                ],
            ];
            $this->forge->addColumn('products', $fields);
        }
    }

    public function down()
    {
        // Periksa apakah kolom 'is_active' ada sebelum mencoba menghapusnya
        if ($this->db->fieldExists('is_active', 'products')) {
            $this->forge->dropColumn('products', 'is_active');
        }
    }
}

