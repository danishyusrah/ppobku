<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'product_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'product_sku' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'comment'    => 'SKU dari Digiflazz (buyer_sku_code)'
            ],
            'category' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'brand' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'type' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'base_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'comment'    => 'Harga modal dari Digiflazz'
            ],
            'selling_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'comment'    => 'Harga yang kita jual ke user'
            ],
            'is_active' => [
                'type'       => 'BOOLEAN',
                'default'    => true,
                'comment'    => 'Status dari Digiflazz (buyer_product_status)'
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'stock' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'comment'    => 'Stok dari Digiflazz'
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('products');
    }

    public function down()
    {
        $this->forge->dropTable('products');
    }
}
