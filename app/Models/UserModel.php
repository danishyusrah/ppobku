<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object'; // Mengembalikan data sebagai object
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    // Kolom yang diizinkan untuk diisi (mass assignment)
    protected $allowedFields    = ['name', 'email', 'password', 'balance', 'role'];

    // Menggunakan timestamp (created_at, updated_at) secara otomatis
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Aturan validasi
    protected $validationRules      = [
        'name'     => 'required|min_length[3]|max_length[100]',
        'email'    => 'required|max_length[100]|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[8]',
        'role'     => 'required|in_list[admin,user]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $beforeUpdate   = ['hashPassword'];

    /**
     * Meng-hash password sebelum disimpan ke database.
     *
     * @param array $data
     * @return array
     */
    protected function hashPassword(array $data)
    {
        if (!isset($data['data']['password'])) {
            return $data;
        }

        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        return $data;
    }

    /**
     * Fungsi untuk mengupdate saldo pengguna.
     *
     * @param int   $userId ID pengguna
     * @param float $amount Jumlah yang akan ditambahkan (positif) atau dikurangkan (negatif)
     * @return bool
     */
    public function updateBalance(int $userId, float $amount): bool
    {
        $this->db->transStart();
        $user = $this->find($userId);
        if (!$user) {
            return false;
        }
        $newBalance = $user->balance + $amount;
        $this->update($userId, ['balance' => $newBalance]);
        $this->db->transComplete();

        return $this->db->transStatus();
    }
}
