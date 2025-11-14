<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRoleToUsers extends Migration
{
    public function up()
    {
        // Cek dulu apakah kolom 'role' sudah ada sebelum menambahkannya
        if (!$this->db->fieldExists('role', 'users')) {
            $fields = [
                'role' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '50',
                    'default'    => 'user',
                    'after'      => 'password', // Menempatkan kolom role setelah kolom password
                    'comment'    => 'Hak akses pengguna (e.g., admin, user)',
                ],
            ];
    
            $this->forge->addColumn('users', $fields);
        }
    }

    public function down()
    {
        // Cek dulu apakah kolom 'role' ada sebelum menghapusnya
        if ($this->db->fieldExists('role', 'users')) {
            $this->forge->dropColumn('users', 'role');
        }
    }
}

