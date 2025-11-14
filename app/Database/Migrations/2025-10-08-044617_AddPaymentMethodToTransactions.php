<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaymentMethodToTransactions extends Migration
{
    public function up()
    {
        $fields = [
            'payment_method' => [
                'type'       => "ENUM('gateway', 'balance')",
                'default'    => 'gateway',
                'after'      => 'status',
                'comment'    => 'Metode pembayaran yang digunakan'
            ],
        ];
        $this->forge->addColumn('transactions', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('transactions', 'payment_method');
    }
}
