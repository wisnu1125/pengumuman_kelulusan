<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ====================================
// DEFAULT ROUTE
// ====================================
$routes->get('/', 'Home::index');

// ====================================
// SISWA ROUTES (PUBLIC)
// ====================================
$routes->group('', function($routes) {
    // Halaman Login Siswa
    $routes->get('login', 'Siswa\SiswaController::login', ['as' => 'siswa.login']);
    $routes->post('login/verify', 'Siswa\SiswaController::verify', ['as' => 'siswa.verify']);
    
    // Halaman Hasil Kelulusan
    $routes->get('hasil', 'Siswa\SiswaController::hasil', ['as' => 'siswa.hasil']);
    
    // Logout Siswa
    $routes->get('logout', 'Siswa\SiswaController::logout', ['as' => 'siswa.logout']);

    // TEMPORARY ROUTE - HAPUS SETELAH PASSWORD FIX!
    $routes->get('fix-password', 'Siswa\SiswaController::fixPassword');
    $routes->get('test-login', 'Siswa\SiswaController::testLogin');
});

// ====================================
// ADMIN ROUTES (PUBLIC - TIDAK PERLU LOGIN)
// ====================================
$routes->group('admin', function($routes) {
    // Admin Login (HARUS DI LUAR FILTER)
    $routes->get('login', 'Admin\AuthController::login', ['as' => 'admin.login']);
    $routes->post('login/process', 'Admin\AuthController::processLogin', ['as' => 'admin.login.process']);
});

// ====================================
// ADMIN ROUTES (PROTECTED - PERLU LOGIN)
// ====================================
$routes->group('admin', ['filter' => 'adminauth'], function($routes) {
    
    // Logout
    $routes->get('logout', 'Admin\AuthController::logout', ['as' => 'admin.logout']);
    
    // Admin Dashboard
    $routes->get('dashboard', 'Admin\DashboardController::index', ['as' => 'admin.dashboard']);
    
    // ====================================
    // CRUD SISWA
    // ====================================
    $routes->group('siswa', function($routes) {
        // List Siswa
        $routes->get('/', 'Admin\SiswaController::index', ['as' => 'admin.siswa.index']);
        
        // Create Siswa
        $routes->get('create', 'Admin\SiswaController::create', ['as' => 'admin.siswa.create']);
        $routes->post('store', 'Admin\SiswaController::store', ['as' => 'admin.siswa.store']);
        
        // Edit Siswa
        $routes->get('edit/(:num)', 'Admin\SiswaController::edit/$1', ['as' => 'admin.siswa.edit']);
        $routes->post('update/(:num)', 'Admin\SiswaController::update/$1', ['as' => 'admin.siswa.update']);
        
        // Delete Siswa
        $routes->post('delete/(:num)', 'Admin\SiswaController::delete/$1', ['as' => 'admin.siswa.delete']);
        $routes->get('delete/(:num)', 'Admin\SiswaController::delete/$1'); // Support GET juga
        
        // Detail Siswa
        $routes->get('detail/(:num)', 'Admin\SiswaController::detail/$1', ['as' => 'admin.siswa.detail']);
    });
    
    // ====================================
    // KELOLA KETERANGAN
    // ====================================
    $routes->group('keterangan', function($routes) {
        // Tambah Keterangan (via AJAX atau Form)
        $routes->post('create/(:num)', 'Admin\KeteranganController::create/$1', ['as' => 'admin.keterangan.create']);
        
        // Edit Keterangan
        $routes->get('edit/(:num)', 'Admin\KeteranganController::edit/$1', ['as' => 'admin.keterangan.edit']);
        $routes->post('update/(:num)', 'Admin\KeteranganController::update/$1', ['as' => 'admin.keterangan.update']);
        
        // Delete Keterangan
        $routes->post('delete/(:num)', 'Admin\KeteranganController::delete/$1', ['as' => 'admin.keterangan.delete']);
        $routes->get('delete/(:num)', 'Admin\KeteranganController::delete/$1'); // Support GET juga
        
        // Get Keterangan by Siswa (AJAX)
        $routes->get('get/(:num)', 'Admin\KeteranganController::getBySiswa/$1', ['as' => 'admin.keterangan.get']);
    });
    
    // ====================================
    // IMPORT & EXPORT EXCEL
    // ====================================
    $routes->group('excel', function($routes) {
        // Import Excel
        $routes->get('import', 'Admin\ExcelController::importForm', ['as' => 'admin.excel.import']);
        $routes->post('import/process', 'Admin\ExcelController::processImport', ['as' => 'admin.excel.import.process']);
        
        // Download Template Excel
        $routes->get('template', 'Admin\ExcelController::downloadTemplate', ['as' => 'admin.excel.template']);
        
        // Export Data Siswa (Optional)
        $routes->get('export', 'Admin\ExcelController::exportSiswa', ['as' => 'admin.excel.export']);
    });
    
    // ====================================
    // PENGATURAN JADWAL PENGUMUMAN (NEW - PROTECTED)
    // ====================================
    $routes->get('pengaturan', 'Admin\PengaturanController::index', ['as' => 'admin.pengaturan.index']);
    $routes->post('pengaturan/update', 'Admin\PengaturanController::update', ['as' => 'admin.pengaturan.update']);
    $routes->post('pengaturan/toggle-status', 'Admin\PengaturanController::toggleStatus', ['as' => 'admin.pengaturan.toggle']); // AJAX
});

// ====================================
// API ROUTES (Optional - untuk AJAX)
// ====================================
$routes->group('api', function($routes) {
    // Check NIS (untuk validasi real-time)
    $routes->post('check-nis', 'Api\SiswaApiController::checkNis', ['as' => 'api.check.nis']);
    
    // Get Keterangan by Siswa ID
    $routes->get('keterangan/(:num)', 'Api\KeteranganApiController::getBySiswa/$1', ['as' => 'api.keterangan.get']);
});

// ====================================
// ERROR ROUTES
// ====================================
$routes->set404Override(function() {
    return view('errors/html/error_404');
});