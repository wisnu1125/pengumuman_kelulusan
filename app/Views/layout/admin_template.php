<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin - Pengumuman Kelulusan' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logoavatar.png'); ?>">
    <style>
        :root {
            /* Palette Tema Admin - Deep Blue Premium */
            --primary: #406AAF;         
            --primary-dark: #124170;
            --primary-soft: #eef2ff;
            --sidebar-bg: #0b1f38;
            --sidebar-hover: rgba(64, 106, 175, 0.2);
            --bg-body: #f1f5f9; /* Slate 100 */
            --card-bg: #ffffff;
            
            /* Warna text gelap yang tegas */
            --text-dark: #1e293b; /* Slate 800 */
            --text-grey: #475569; /* Slate 600 */
            
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            
            --radius-md: 12px;
            --radius-lg: 20px;
            --shadow-sm: 0 2px 10px rgba(0,0,0,0.02);
            --shadow-md: 0 8px 20px rgba(18, 65, 112, 0.06);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
            font-size: 14px;
            overflow-x: hidden;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #050d18 100%);
            padding-top: 25px;
            padding-bottom: 20px;
            box-shadow: 4px 0 25px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar::-webkit-scrollbar { width: 5px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ffffff 0%, #e2e8f0 100%);
            border-radius: 16px;
            margin-bottom: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
            animation: floating 3s ease-in-out infinite;
            overflow: hidden;
        }
        
        .brand-logo img {
            width: 85%;
            height: 85%;
            object-fit: contain;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .sidebar-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 0 20px;
        }

        .sidebar-header h5 {
            color: white;
            font-weight: 800;
            letter-spacing: 1.5px;
            font-size: 15px;
            margin-bottom: 4px;
            margin-top: 12px;
        }

        .sidebar-header small {
            color: rgba(255,255,255,0.5);
            font-size: 10px;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 13px 20px;
            margin: 4px 15px;
            border-radius: var(--radius-md);
            font-weight: 500;
            font-size: 13.5px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            position: relative;
        }

        .sidebar .nav-link i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            font-size: 16px;
            transition: transform 0.3s ease;
        }

        .sidebar .nav-link:hover {
            background-color: var(--sidebar-hover);
            color: #ffffff;
            transform: translateX(5px);
        }

        .sidebar .nav-link:hover i {
            transform: scale(1.15);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(90deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #ffffff;
            box-shadow: 0 4px 15px rgba(64, 106, 175, 0.4);
            font-weight: 600;
        }

        .sidebar .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 70%;
            background: white;
            border-radius: 0 4px 4px 0;
        }

        /* Menu Divider */
        .sidebar .nav-divider {
            height: 1px;
            background: rgba(255,255,255,0.1);
            margin: 15px 20px;
        }

        /* Sidebar Watermark Premium */
        .sidebar-footer {
            margin-top: auto;
            padding: 20px 15px 0;
        }
        
        .premium-badge {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 18px 15px;
            border-radius: 12px;
            text-align: center;
        }

        .premium-badge i {
            font-size: 18px;
            margin-bottom: 8px;
            display: block;
        }

        /* Sidebar Overlay for Mobile */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(11, 31, 56, 0.7);
            backdrop-filter: blur(5px);
            z-index: 990;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .btn-close-sidebar {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            color: white;
            font-size: 18px;
            width: 36px;
            height: 36px;
            display: none;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-close-sidebar:hover { 
            background: rgba(255,255,255,0.2); 
            transform: rotate(90deg);
        }

        /* ================= NAVBAR ================= */
        .navbar-admin {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            border-bottom: 1px solid rgba(0,0,0,0.06);
            padding: 15px 25px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .sidebar-toggle {
            display: none;
            background: var(--primary-soft);
            border: 1px solid rgba(64, 106, 175, 0.2);
            color: var(--primary-dark);
            padding: 8px 14px;
            border-radius: 10px;
            cursor: pointer;
            margin-right: 15px;
            transition: all 0.3s;
            font-size: 16px;
        }
        .sidebar-toggle:hover { 
            background: rgba(64, 106, 175, 0.2); 
            transform: scale(1.05);
        }

        .navbar-admin .navbar-brand {
            font-weight: 700;
            color: var(--primary-dark);
            letter-spacing: 0.5px;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
        }

        .navbar-admin .navbar-brand i {
            margin-right: 10px;
            opacity: 0.6;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8fafc;
            padding: 8px 18px 8px 8px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 13.5px;
            color: var(--primary-dark);
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .admin-profile:hover {
            background: var(--primary-soft);
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(64, 106, 175, 0.15);
        }

        .admin-profile i {
            font-size: 26px;
            color: var(--primary);
        }

        /* ================= MAIN CONTENT & CARDS ================= */
        .main-content {
            padding: 35px;
            animation: fadeIn 0.6s ease forwards;
            min-height: calc(100vh - 80px);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            box-shadow: var(--shadow-md);
            border-radius: var(--radius-lg);
            border: 1px solid rgba(18, 65, 112, 0.05);
            margin-bottom: 25px;
            background-color: var(--card-bg);
            color: var(--text-dark);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 12px 30px rgba(18, 65, 112, 0.12);
        }

        .card-header {
            background-color: transparent;
            color: var(--primary-dark);
            border-bottom: 2px solid #f1f5f9;
            border-radius: var(--radius-lg) var(--radius-lg) 0 0 !important;
            font-weight: 700;
            padding: 20px 25px;
            font-size: 15px;
            letter-spacing: 0.3px;
        }

        /* ================= STATS CARDS ================= */
        .stats-card {
            border-left: 5px solid;
            padding: 25px;
            border-radius: var(--radius-md);
            background: var(--card-bg);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .stats-card::after {
            content: '\f0c0';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: -10px;
            bottom: -20px;
            font-size: 80px;
            opacity: 0.05;
            transform: rotate(-15deg);
        }

        .stats-card.lulus { border-left-color: var(--success); }
        .stats-card.lulus::after { content: '\f00c'; color: var(--success); }
        
        .stats-card.tidak-lulus { border-left-color: var(--danger); }
        .stats-card.tidak-lulus::after { content: '\f00d'; color: var(--danger); }
        
        .stats-card.bersyarat { border-left-color: var(--warning); }
        .stats-card.bersyarat::after { content: '\f071'; color: var(--warning); }
        
        .stats-card.total { border-left-color: var(--info); }
        .stats-card.total::after { content: '\f0c0'; color: var(--info); }

        /* ================= TABLE & BUTTONS ================= */
        .table-responsive {
            border-radius: var(--radius-md);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .table { margin-bottom: 0; }

        .table thead th {
            background-color: #f8fafc;
            color: #334155;
            font-size: 12.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
            padding: 15px;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            font-size: 14px;
            color: #1e293b;
            font-weight: 500;
            border-bottom: 1px solid #f1f5f9;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        .btn {
            border-radius: 10px;
            font-weight: 600;
            font-size: 13px;
            padding: 9px 18px;
            transition: all 0.3s;
            border: none;
        }

        .btn-action {
            margin: 2px;
            padding: 7px 14px;
        }

        .btn-primary { 
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); 
            box-shadow: 0 4px 12px rgba(64,106,175,0.25); 
            color: white; 
        }
        .btn-primary:hover { 
            background: linear-gradient(135deg, var(--primary-dark) 0%, #0a1929 100%);
            transform: translateY(-2px); 
            box-shadow: 0 6px 16px rgba(64,106,175,0.35); 
            color: white; 
        }

        .btn-success {
            background: var(--success);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
            color: white;
        }
        .btn-success:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
            color: white;
        }

        .btn-danger {
            background: var(--danger);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
            color: white;
        }
        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(239, 68, 68, 0.35);
            color: white;
        }

        .btn-warning {
            background: var(--warning);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            color: white;
        }
        .btn-warning:hover {
            background: #d97706;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
            color: white;
        }

        .btn-info {
            background: var(--info);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
            color: white;
        }
        .btn-info:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.35);
            color: white;
        }

        /* ================= STATUS BADGES ================= */
        .status-badge {
            padding: 6px 14px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 11px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            display: inline-block;
        }
        
        .status-lulus { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .status-tidak-lulus { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .status-bersyarat { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

        /* ================= ALERTS & UTILS ================= */
        .alert {
            border-radius: var(--radius-md);
            border: none;
            font-weight: 500;
            font-size: 13.5px;
            padding: 16px 20px;
            display: flex;
            align-items: flex-start;
            box-shadow: var(--shadow-sm);
        }
        .alert i { font-size: 18px; margin-right: 12px; margin-top: 2px; }

        .keterangan-item {
            border-left: 4px solid var(--primary);
            padding: 15px 20px;
            margin-bottom: 12px;
            background-color: #f8fafc;
            border-radius: 0 var(--radius-md) var(--radius-md) 0;
            font-size: 13.5px;
            color: var(--text-dark);
            transition: all 0.3s;
        }
        .keterangan-item:hover { 
            background-color: #f1f5f9; 
            transform: translateX(5px);
        }
        
        /* ================= MOBILE ADJUSTMENT & HAMBURGER ================= */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -300px;
                width: 280px;
                box-shadow: none;
                z-index: 1001;
            }
            .sidebar.show {
                transform: translateX(300px);
                box-shadow: 4px 0 30px rgba(0,0,0,0.5);
            }
            .sidebar-overlay.show {
                display: block;
                opacity: 1;
            }
            .sidebar-toggle { display: inline-flex; align-items: center; }
            .btn-close-sidebar { display: flex; align-items: center; justify-content: center; }
            .main-content { padding: 20px 15px; }
            .navbar-admin { padding: 12px 15px; }
            .admin-profile span { display: none; }
            .admin-profile i { font-size: 28px; }
            .admin-profile { padding: 4px; background: transparent; border: none; }
            .navbar-admin .navbar-brand { font-size: 1rem; }
            .stats-card { padding: 20px; }
        }

        @media (max-width: 576px) {
            .table thead th { font-size: 11px; padding: 10px; }
            .table tbody td { font-size: 12px; padding: 10px; }
            .btn-action { padding: 5px 10px; font-size: 11px; }
        }
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-md-2 sidebar" id="adminSidebar">
                <button class="btn-close-sidebar" id="closeSidebar">
                    <i class="fas fa-times"></i>
                </button>

                <div class="sidebar-header">
                    <div class="brand-logo mx-auto">
                        <img src="<?= base_url('assets/img/logoavatar.png') ?>" alt="Logo" onerror="this.style.display='none'">
                    </div>
                    <h5>ADMIN PANEL</h5>
                    <small>SISTEM KELULUSAN</small>
                </div>
                
                <nav class="nav flex-column">
                    <a class="nav-link <?= (uri_string() == 'admin/dashboard') ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                        <i class="fas fa-gauge-high"></i> Dashboard
                    </a>
                    
                    <a class="nav-link <?= (strpos(uri_string(), 'admin/siswa') !== false) ? 'active' : '' ?>" href="<?= base_url('admin/siswa') ?>">
                        <i class="fas fa-user-graduate"></i> Data Siswa
                    </a>
                    
                    <a class="nav-link <?= (strpos(uri_string(), 'admin/excel') !== false) ? 'active' : '' ?>" href="<?= base_url('admin/excel/import') ?>">
                        <i class="fas fa-file-excel"></i> Import Excel
                    </a>
                    
                    <div class="nav-divider"></div>
                    
                    <a class="nav-link <?= (strpos(uri_string(), 'admin/pengaturan') !== false) ? 'active' : '' ?>" href="<?= base_url('admin/pengaturan') ?>">
                        <i class="fas fa-clock"></i> Jadwal Pengumuman
                    </a>
                    
                    <div class="nav-divider"></div>
                    
                    <a class="nav-link text-danger" href="<?= base_url('admin/logout') ?>" onclick="return confirm('Yakin ingin logout dari sistem?')">
                        <i class="fas fa-right-from-bracket"></i> Logout Sistem
                    </a>
                </nav>

                <div class="sidebar-footer">
                    <div class="premium-badge">
                        <i class="fa-solid fa-diamond text-warning"></i>
                        <div class="text-white-50" style="font-size: 9px; letter-spacing: 1px; font-weight: 600;">POWERED BY</div>
                        <div class="text-white" style="font-size: 11px; font-weight: 800; letter-spacing: 1.5px;">DOUBLEU.ID</div>
                        <div class="text-warning" style="font-size: 9px; font-weight: 700; margin-top: 2px;">WISNU ANDREAN</div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-10 bg-body">
                <nav class="navbar navbar-admin navbar-expand-lg navbar-light">
                    <div class="container-fluid px-0 px-md-3">
                        <div class="navbar-brand mb-0">
                            <button class="sidebar-toggle" id="openSidebar">
                                <i class="fas fa-bars"></i>
                            </button>
                            <i class="fa-solid fa-layer-group me-2 d-none d-sm-inline-block"></i> 
                            <span><?= $title ?? 'Dashboard' ?></span>
                        </div>
                        <div class="ms-auto">
                            <div class="admin-profile">
                                <i class="fas fa-circle-user"></i> 
                                <span><?= session()->get('admin_username') ?? 'Administrator' ?></span>
                            </div>
                        </div>
                    </div>
                </nav>
                
                <div class="main-content">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert" style="background: #ecfdf5; border-left: 4px solid var(--success); color: #064e3b;">
                            <i class="fas fa-circle-check text-success"></i>
                            <div><?= session()->getFlashdata('success') ?></div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background: #fef2f2; border-left: 4px solid var(--danger); color: #7f1d1d;">
                            <i class="fas fa-circle-exclamation text-danger"></i>
                            <div><?= session()->getFlashdata('error') ?></div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background: #fef2f2; border-left: 4px solid var(--danger); color: #7f1d1d;">
                            <i class="fas fa-triangle-exclamation text-danger"></i> 
                            <div>
                                <strong class="d-block mb-2">Terdapat Kesalahan:</strong>
                                <ul class="mb-0 ps-3" style="font-size: 13px;">
                                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                        <li><?= $error ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?= $this->renderSection('content') ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // FIX MODAL: Pindahkan semua modal ke body untuk memecahkan masalah z-index & animasi
            $('.modal').appendTo('body');

            // Buka Sidebar Mobile
            $('#openSidebar').click(function() {
                $('#adminSidebar').addClass('show');
                $('#sidebarOverlay').addClass('show');
                $('body').css('overflow', 'hidden');
            });

            // Tutup Sidebar Mobile
            $('#closeSidebar, #sidebarOverlay').click(function() {
                $('#adminSidebar').removeClass('show');
                $('#sidebarOverlay').removeClass('show');
                $('body').css('overflow', 'auto');
            });

            // Auto dismiss alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);
        });
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>