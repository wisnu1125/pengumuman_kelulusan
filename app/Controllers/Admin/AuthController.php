<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class AuthController extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    /**
     * Halaman Login Admin
     */
    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->has('admin_logged_in') && $this->session->get('admin_logged_in') === true) {
            return redirect()->to(base_url('admin/dashboard'));
        }

        return view('admin/auth/login');
    }

    /**
     * Proses Login Admin
     */
    public function processLogin()
    {
        $validation = \Config\Services::validation();

        // Validasi Input
        $rules = [
            'username' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Username wajib diisi',
                    'min_length' => 'Username minimal 3 karakter'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[4]',
                'errors' => [
                    'required' => 'Password wajib diisi',
                    'min_length' => 'Password minimal 4 karakter'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Hardcoded admin credentials (bisa diganti dengan database)
        // Username: admin, Password: admin123
        $validUsername = 'admin';
        $validPassword = 'admin123';

        if ($username === $validUsername && $password === $validPassword) {
            // Set session admin
            $sessionData = [
                'admin_id' => 1,
                'admin_username' => $username,
                'admin_logged_in' => true
            ];
            $this->session->set($sessionData);

            return redirect()->to(base_url('admin/dashboard'))->with('success', 'Login berhasil! Selamat datang, ' . $username);
        } else {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah!');
        }
    }

    /**
     * Logout Admin
     */
    public function logout()
    {
        // Destroy session admin
        $this->session->remove(['admin_id', 'admin_username', 'admin_logged_in']);
        $this->session->destroy();

        return redirect()->to(base_url('admin/login'))->with('success', 'Logout berhasil');
    }
}