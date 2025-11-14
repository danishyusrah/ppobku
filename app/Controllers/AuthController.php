<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    /**
     * Menampilkan halaman login.
     * Pengguna yang sudah login akan diarahkan ke dashboard.
     */
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            // Jika role admin, arahkan ke admin dashboard
            if (session()->get('role') === 'admin') {
                return redirect()->to(site_url('admin/dashboard'));
            }
            // Jika role user biasa, arahkan ke user dashboard
            return redirect()->to(site_url('dashboard'));
        }
        return view('auth/login');
    }

    /**
     * Memproses data dari form login.
     */
    public function attemptLogin()
    {
        // Aturan validasi
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[8]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Cari user berdasarkan email
        $user = $userModel->where('email', $email)->first();

        // Verifikasi user dan password
        if ($user && password_verify($password, $user->password)) {
            // Set session data
            $sessionData = [
                'user_id'    => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'role'       => $user->role,
                'isLoggedIn' => true,
            ];

            session()->set($sessionData);

            // Cek role dan redirect
            if ($user->role === 'admin') {
                return redirect()->to(site_url('admin/dashboard'))->with('success', 'Login berhasil! Selamat datang, Admin.');
            }

            return redirect()->to(site_url('dashboard'))->with('success', 'Login berhasil!');
        }

        return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
    }
    
    /**
     * Menampilkan halaman registrasi.
     */
    public function register()
    {
        if (session()->get('isLoggedIn')) {
             if (session()->get('role') === 'admin') {
                return redirect()->to(site_url('admin/dashboard'));
            }
            return redirect()->to(site_url('dashboard'));
        }
        return view('auth/register');
    }

    /**
     * Memproses data dari form registrasi.
     */
    public function attemptRegister()
    {
        // Aturan validasi
        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan data ke database
        $userModel = new UserModel();
        
        // Data untuk disimpan. Password tidak di-hash di sini,
        // karena akan di-handle oleh callback di UserModel.
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => 'user', // Secara eksplisit mengatur role untuk pengguna baru
        ];

        // Coba simpan data dan periksa hasilnya
        if ($userModel->save($data)) {
            // Jika berhasil, redirect ke halaman login
            return redirect()->to(site_url('auth/login'))->with('success', 'Registrasi berhasil! Silakan login.');
        } else {
            // Jika gagal, kembali ke form registrasi dengan error dari model
            return redirect()->back()->withInput()->with('errors', $userModel->errors());
        }
    }

    /**
     * Proses logout.
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('auth/login'))->with('success', 'Anda telah berhasil logout.');
    }
}

