<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Redirect ke halaman login siswa
        return redirect()->to(base_url('login'));
    }
}