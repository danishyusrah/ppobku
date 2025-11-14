<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'order_id',
        'user_id',
        'product_id',
        'customer_no',
        'total_price',
        'status',
        'provider_ref_id',
        'notes',
        'provider_details', // <-- Kolom baru ditambahkan
        'payment_method'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Mengambil data transaksi dengan join ke tabel user dan produk.
     * Jika user_id diberikan, akan memfilter berdasarkan user tersebut.
     * @param int|null $userId
     * @return array
     */
    public function findWithDetails(int $userId = null)
    {
        $builder = $this->select('transactions.*, users.name as user_name, products.product_name')
                        ->join('users', 'users.id = transactions.user_id')
                        ->join('products', 'products.id = transactions.product_id');

        if ($userId) {
            $builder->where('transactions.user_id', $userId);
        }

        return $builder->orderBy('transactions.created_at', 'DESC')->findAll();
    }
}
