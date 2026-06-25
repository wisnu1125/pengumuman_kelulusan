<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= $pengaturan['pengumuman_judul'] ?? 'Pengumuman Kelulusan' ?> - SMPIT Wahdatul Ummah</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/img/logoavatar.png'); ?>">

    <style>
        :root {
            --primary: #406AAF;
            --primary-dark: #124170;
            --primary-soft: #eef2ff;
            --accent: #124170;
            --text-dark: #1e293b;
            --text-grey: #64748b;
            --bg-body: #f1f5f9;
            --danger: #dc2626;
            --success: #059669;
            --warning: #f59e0b;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.75);
            --glass-border: rgba(255, 255, 255, 0.9);
            --glass-shadow: 0 8px 32px rgba(18, 65, 112, 0.1);
            --radius-std: 12px;
            --radius-lg: 16px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle at 20% 50%, rgba(64, 106, 175, 0.15) 0%, transparent 50%),
                              radial-gradient(circle at 80% 80%, rgba(18, 65, 112, 0.15) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .main-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Header */
        .header-section {
            text-align: center;
            margin-bottom: 28px;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.2s backwards;
            position: relative;
        }

        .header-section::before,
        .header-section::after {
            content: '';
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            opacity: 0.15;
            filter: blur(40px);
            pointer-events: none;
        }

        .header-section::before {
            background: var(--primary);
            top: -20px;
            left: -30px;
            animation: floatBubble 8s ease-in-out infinite;
        }

        .header-section::after {
            background: var(--primary-dark);
            top: 10px;
            right: -30px;
            animation: floatBubble 6s ease-in-out infinite reverse;
        }

        @keyframes floatBubble {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(10px, -10px) scale(1.1); }
        }

        .logo-container {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--white) 0%, #f8fafc 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(18, 65, 112, 0.25),
                        0 0 0 1px rgba(255, 255, 255, 0.15),
                        inset 0 1px 0 rgba(255, 255, 255, 0.8);
            animation: logoFloat 3s ease-in-out infinite, pulseGlow 4s infinite;
            position: relative;
            z-index: 1;
        }

        @keyframes logoFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(2deg); }
        }

        @keyframes pulseGlow {
            0%, 100% { 
                box-shadow: 0 10px 30px rgba(18, 65, 112, 0.25),
                            0 0 0 1px rgba(255, 255, 255, 0.15),
                            inset 0 1px 0 rgba(255, 255, 255, 0.8);
            }
            50% { 
                box-shadow: 0 12px 40px rgba(64, 106, 175, 0.45),
                            0 0 0 1px rgba(255, 255, 255, 0.25),
                            0 0 30px rgba(64, 106, 175, 0.4),
                            inset 0 1px 0 rgba(255, 255, 255, 0.8);
            }
        }

        .logo-img {
            width: 85%;
            height: 85%;
            object-fit: contain;
        }

        .school-name {
            font-size: 10px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.5);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 12px;
            display: inline-block;
            padding: 6px 14px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.4s backwards;
        }

        .page-title {
            font-size: 22px;
            font-weight: 900;
            color: var(--white);
            line-height: 1.3;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.5s backwards;
        }

        .page-title span {
            background: linear-gradient(135deg, #fff 0%, rgba(255, 255, 255, 0.8) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.85; }
        }

        .page-subtitle {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.65);
            line-height: 1.6;
            max-width: 340px;
            margin: 0 auto;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.6s backwards;
        }

        /* Time Badge */
        .time-badge {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: var(--radius-std);
            padding: 12px 16px;
            margin: 0 auto 24px;
            text-align: center;
            max-width: 220px;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.3s backwards;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1),
                        inset 0 1px 0 rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .time-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: timeBadgeShine 4s infinite;
        }

        @keyframes timeBadgeShine {
            0% { left: -100%; }
            50%, 100% { left: 100%; }
        }

        .time-badge .date {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.7);
            display: block;
            margin-bottom: 4px;
            position: relative;
            z-index: 1;
        }

        .time-badge .time {
            font-size: 14px;
            font-weight: 700;
            color: var(--white);
            letter-spacing: 1.5px;
            position: relative;
            z-index: 1;
        }

        /* ========== BLOCKED SECTION STYLES ========== */
        .blocked-section {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.4s backwards;
            margin-bottom: 20px;
        }
        
        .blocked-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            padding: 40px 24px;
            box-shadow: var(--glass-shadow);
            text-align: center;
        }
        
        .blocked-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 24px;
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.15) 0%, rgba(239, 68, 68, 0.15) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulseIcon 2s ease-in-out infinite;
        }
        
        .blocked-icon i {
            font-size: 36px;
            color: #dc2626;
        }
        
        @keyframes pulseIcon {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .blocked-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 12px;
        }
        
        .blocked-message {
            font-size: 13px;
            color: var(--text-grey);
            line-height: 1.6;
            margin-bottom: 24px;
            max-width: 350px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .countdown-box {
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
            border: 2px solid #c7d2fe;
            border-radius: var(--radius-std);
            padding: 20px;
            margin-top: 24px;
        }
        
        .countdown-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--primary-dark);
            margin-bottom: 8px;
        }
        
        .countdown-date {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 4px;
        }
        
        .countdown-time {
            font-size: 13px;
            font-weight: 600;
            color: var(--primary-dark);
            margin-bottom: 20px;
        }
        
        .countdown-timer {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 16px;
        }
        
        .timer-segment {
            background: white;
            border-radius: 8px;
            padding: 12px 8px;
            box-shadow: 0 2px 8px rgba(64, 106, 175, 0.1);
        }
        
        .timer-number {
            display: block;
            font-size: 24px;
            font-weight: 900;
            color: var(--primary);
            line-height: 1;
            margin-bottom: 6px;
        }
        
        .timer-label {
            display: block;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-grey);
        }
        
        .info-contact {
            background: #fef2f2;
            color: #dc2626;
            padding: 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        /* Form Section */
        .form-section {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            padding: 24px 20px;
            box-shadow: var(--glass-shadow);
            margin-bottom: 20px;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.4s backwards;
            position: relative;
            overflow: hidden;
        }

        .form-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(64, 106, 175, 0.1) 0%, transparent 70%);
            animation: rotateGlow 15s linear infinite;
        }

        @keyframes rotateGlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .form-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .form-header h3 {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .form-header h3 i {
            color: var(--primary);
            font-size: 14px;
        }

        .form-header p {
            font-size: 10px;
            color: var(--text-grey);
        }

        .alert-error {
            background: #fef2f2;
            color: var(--danger);
            padding: 12px 14px;
            border-radius: var(--radius-std);
            border: 1px solid #fecaca;
            font-size: 11px;
            font-weight: 500;
            margin-bottom: 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            animation: slideDown 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-label i {
            color: var(--primary);
            font-size: 12px;
        }

        .input-wrapper {
            position: relative;
        }

        .clean-input {
            width: 100%;
            padding: 13px 14px 13px 40px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: var(--text-dark);
            background: var(--white);
            border: 2px solid #e2e8f0;
            border-radius: var(--radius-std);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .clean-input:hover {
            border-color: #cbd5e1;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .clean-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(64, 106, 175, 0.1),
                        0 4px 12px rgba(64, 106, 175, 0.15);
            transform: translateY(-1px);
            background: #fafbfc;
        }

        .clean-input.error {
            border-color: var(--danger);
            background: #fef2f2;
            animation: shake 0.5s cubic-bezier(0.36, 0.07, 0.19, 0.97);
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-4px); }
            20%, 40%, 60%, 80% { transform: translateX(4px); }
        }

        .clean-input.success {
            border-color: var(--success);
            background: #f0fdf4;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            color: #94a3b8;
            transition: color 0.3s;
        }

        .clean-input:focus + .input-icon {
            color: var(--primary);
        }

        .input-feedback {
            font-size: 10px;
            margin-top: 6px;
            margin-left: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--text-grey);
        }

        .input-feedback i {
            font-size: 11px;
        }

        .input-feedback.error {
            color: var(--danger);
        }

        .input-feedback.success {
            color: var(--success);
        }

        .input-feedback.info {
            color: var(--primary);
        }

        .input-feedback strong {
            background: #e2e8f0;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 600;
        }

        /* Date Input Special */
        .clean-input.date-input {
            letter-spacing: 1.2px;
            font-weight: 600;
        }

        /* Button */
        .btn-primary {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: var(--white);
            border: none;
            border-radius: var(--radius-std);
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-top: 20px;
            box-shadow: 0 4px 14px rgba(18, 65, 112, 0.3);
            position: relative;
            overflow: hidden;
            animation: pulseLightButton 2.5s ease-in-out infinite;
        }

        @keyframes pulseLightButton {
            0%, 100% {
                box-shadow: 0 4px 14px rgba(18, 65, 112, 0.3),
                            0 0 0 0 rgba(64, 106, 175, 0.4);
            }
            50% {
                box-shadow: 0 6px 20px rgba(64, 106, 175, 0.5),
                            0 0 0 8px rgba(64, 106, 175, 0);
            }
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-primary:hover:not(:disabled)::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: skewX(-20deg);
            animation: buttonShine 3s infinite;
        }

        @keyframes buttonShine {
            0% { left: -100%; }
            20%, 100% { left: 150%; }
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 24px rgba(18, 65, 112, 0.4),
                        0 0 0 0 rgba(64, 106, 175, 0);
            animation: none;
        }

        .btn-primary:active:not(:disabled) {
            transform: scale(0.98);
        }

        .btn-primary:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            box-shadow: none;
            animation: none;
        }

        .btn-primary i {
            font-size: 14px;
            position: relative;
            z-index: 1;
        }

        .btn-primary span {
            position: relative;
            z-index: 1;
        }

        /* Cooldown Badge */
        .cooldown-badge {
            margin-top: 12px;
            background: #fef2f2;
            color: var(--danger);
            padding: 10px;
            border-radius: var(--radius-std);
            text-align: center;
            font-size: 11px;
            font-weight: 600;
            display: none;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: 1px dashed #fca5a5;
        }

        /* Info Section */
        .info-section {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.5s backwards;
        }

        .info-header {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-header::before {
            content: '';
            display: block;
            width: 16px;
            height: 2px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 2px;
        }

        .info-list {
            display: grid;
            gap: 10px;
        }

        .info-item {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: var(--radius-std);
            padding: 12px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .info-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s;
        }

        .info-item:hover::before {
            left: 100%;
        }

        .info-item:hover {
            background: rgba(255, 255, 255, 0.14);
            transform: translateX(4px);
            border-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .info-icon {
            min-width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .info-item:hover .info-icon {
            transform: scale(1.1) rotate(5deg);
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .info-content h4 {
            font-size: 11px;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 3px;
        }

        .info-content p {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.5;
        }

        /* Footer */
        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 9px;
            color: rgba(255, 255, 255, 0.5);
            padding-bottom: 20px;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.6s backwards;
        }

        /* Responsive */
        @media (max-width: 380px) {
            .main-wrapper {
                padding: 16px 12px;
            }
            
            .form-section, .blocked-card {
                padding: 20px 16px;
            }
            
            .page-title {
                font-size: 18px;
            }
            
            .countdown-timer {
                gap: 8px;
            }
            
            .timer-number {
                font-size: 20px;
            }
            
            .timer-label {
                font-size: 8px;
            }
        }

        /* Loading State */
        .btn-primary.loading {
            pointer-events: none;
        }

        .btn-primary.loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

    <div class="main-wrapper">

        <!-- Header -->
        <div class="header-section">
            <div class="logo-container">
                <img src="<?= base_url('assets/img/logoavatar.png') ?>" 
                     alt="Logo" 
                     class="logo-img"
                     onerror="this.style.display='none'">
            </div>
            
            <div class="school-name">SMPIT Wahdatul Ummah</div>
            <h1 class="page-title"><span><?= $pengaturan['pengumuman_judul'] ?? 'Pengumuman Kelulusan' ?></span></h1>
            <p class="page-subtitle">Verifikasi identitas Anda untuk melihat hasil kelulusan</p>
        </div>

        <!-- Time Badge -->
        <div class="time-badge">
            <span class="date" id="liveDate">Loading...</span>
            <span class="time" id="liveTime">--:--</span>
        </div>

        <?php if (!$akses['accessible']): ?>
            <!-- ========== JIKA PENGUMUMAN BELUM DAPAT DIAKSES ========== -->
            <div class="blocked-section">
                <div class="blocked-card">
                    <div class="blocked-icon">
                        <?php if ($akses['status'] === 'belum_dimulai'): ?>
                            <i class="fa-solid fa-hourglass-half"></i>
                        <?php elseif ($akses['status'] === 'sudah_berakhir'): ?>
                            <i class="fa-solid fa-lock"></i>
                        <?php else: ?>
                            <i class="fa-solid fa-ban"></i>
                        <?php endif; ?>
                    </div>
                    
                    <h3 class="blocked-title">
                        <?php if ($akses['status'] === 'belum_dimulai'): ?>
                            Pengumuman Belum Dibuka
                        <?php elseif ($akses['status'] === 'sudah_berakhir'): ?>
                            Pengumuman Sudah Ditutup
                        <?php else: ?>
                            Akses Ditutup Sementara
                        <?php endif; ?>
                    </h3>
                    
                    <p class="blocked-message">
                        <?= $akses['message'] ?>
                    </p>
                    
                    <?php if ($akses['status'] === 'belum_dimulai' && $akses['mulai']): ?>
                        <div class="countdown-box">
                            <div class="countdown-label">Dibuka pada:</div>
                            <div class="countdown-date">
                                <?= date('d F Y', strtotime($akses['mulai'])) ?>
                            </div>
                            <div class="countdown-time">
                                Pukul <?= date('H:i', strtotime($akses['mulai'])) ?> WIB
                            </div>
                            
                            <!-- Real-time Countdown -->
                            <div class="countdown-timer" id="countdownTimer" 
                                 data-target="<?= strtotime($akses['mulai']) * 1000 ?>">
                                <div class="timer-segment">
                                    <span class="timer-number" id="days">00</span>
                                    <span class="timer-label">Hari</span>
                                </div>
                                <div class="timer-segment">
                                    <span class="timer-number" id="hours">00</span>
                                    <span class="timer-label">Jam</span>
                                </div>
                                <div class="timer-segment">
                                    <span class="timer-number" id="minutes">00</span>
                                    <span class="timer-label">Menit</span>
                                </div>
                                <div class="timer-segment">
                                    <span class="timer-number" id="seconds">00</span>
                                    <span class="timer-label">Detik</span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($akses['status'] === 'sudah_berakhir'): ?>
                        <div class="info-contact">
                            <i class="fa-solid fa-phone"></i>
                            Hubungi Tata Usaha untuk informasi lebih lanjut
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        <?php else: ?>
            <!-- ========== JIKA PENGUMUMAN DAPAT DIAKSES, TAMPILKAN FORM ========== -->
            
            <!-- Form Section -->
            <div class="form-section">
                <div class="form-header">
                    <h3><i class="fa-solid fa-shield-check"></i> Verifikasi Data Siswa</h3>
                    <p>Masukkan data dengan benar</p>
                </div>

                <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-error">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span><?= session()->getFlashdata('error') ?></span>
                </div>
                <?php endif; ?>

                <div class="alert-error" id="errorAlert" style="display: none;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span id="errorMessage"></span>
                </div>

                <form action="<?= base_url('login/verify') ?>" method="POST" id="formLogin" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label" for="nis">
                            <i class="fa-solid fa-id-card"></i> Nomor Induk Siswa
                        </label>
                        <div class="input-wrapper">
                            <input type="text" 
                                   class="clean-input" 
                                   id="nis" 
                                   name="nis"
                                   placeholder="Masukkan NIS Anda"
                                   autocomplete="off"
                                   required>
                            <i class="fa-solid fa-hashtag input-icon"></i>
                        </div>
                        <div class="input-feedback info" id="nisFeedback">
                            <i class="fa-solid fa-info-circle"></i>
                            <span>Contoh: <strong>2024001</strong></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="tanggal_lahir">
                            <i class="fa-solid fa-calendar-days"></i> Tanggal Lahir
                        </label>
                        <div class="input-wrapper">
                            <input type="text" 
                                   class="clean-input date-input" 
                                   id="tanggal_lahir" 
                                   name="tanggal_lahir" 
                                   placeholder="DDMMYYYY"
                                   inputmode="numeric"
                                   maxlength="8"
                                   autocomplete="off"
                                   required>
                            <i class="fa-solid fa-calendar-check input-icon"></i>
                        </div>
                        <div class="input-feedback info" id="dateFeedback">
                            <i class="fa-solid fa-info-circle"></i>
                            <span>Format: <strong>DDMMYYYY</strong> (Contoh: <strong>15082006</strong>)</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" id="btnSubmit">
                        <i class="fa-solid fa-lock-open"></i>
                        <span>Buka Hasil Kelulusan</span>
                    </button>

                    <div class="cooldown-badge" id="cooldownBadge">
                        <i class="fa-solid fa-clock"></i>
                        <span>Tunggu <strong id="cooldownTime">10</strong> detik</span>
                    </div>
                </form>
            </div>

        <?php endif; ?>

        <!-- Info Section -->
        <div class="info-section">
            <div class="info-header">Bantuan & Informasi</div>
            
            <div class="info-list">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div class="info-content">
                        <h4>Lupa Data Login?</h4>
                        <p>Hubungi Tata Usaha untuk verifikasi ulang</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div class="info-content">
                        <h4>Data Terenkripsi</h4>
                        <p>Sistem menjamin keamanan dan privasi data Anda</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div class="info-content">
                        <h4>Jam Operasional TU</h4>
                        <p>Senin-Jumat: 07.30-14.00 | Sabtu: 08.00-12.00</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            © 2024 Sistem Kelulusan SMPIT Wahdatul Ummah • Engine by doubleu.id
        </div>

    </div>

    <script>
        // ==================== CLOCK ====================
        function updateClock() {
            const now = new Date();
            const optionsDate = { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' };
            const dateString = now.toLocaleDateString('id-ID', optionsDate);
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            
            document.getElementById('liveDate').textContent = dateString;
            document.getElementById('liveTime').textContent = `${hours}:${minutes} WIB`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // ==================== COUNTDOWN TIMER ====================
        const timerElement = document.getElementById('countdownTimer');
        
        if (timerElement) {
            const targetTime = parseInt(timerElement.dataset.target);
            
            function updateCountdown() {
                const now = new Date().getTime();
                const distance = targetTime - now;
                
                if (distance < 0) {
                    // Countdown selesai, reload halaman
                    location.reload();
                    return;
                }
                
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                document.getElementById('days').textContent = String(days).padStart(2, '0');
                document.getElementById('hours').textContent = String(hours).padStart(2, '0');
                document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
                document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
            }
            
            updateCountdown();
            setInterval(updateCountdown, 1000);
        }

        // ==================== VALIDATION (Hanya jalan jika form ada) ====================
        const nisInput = document.getElementById('nis');
        const tanggalLahirInput = document.getElementById('tanggal_lahir');
        
        if (nisInput && tanggalLahirInput) {
            const nisFeedback = document.getElementById('nisFeedback');
            const dateFeedback = document.getElementById('dateFeedback');

            // NIS Validation
            nisInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
                
                if (this.value.length > 0) {
                    if (this.value.length >= 4) {
                        this.classList.remove('error');
                        this.classList.add('success');
                        nisFeedback.className = 'input-feedback success';
                        nisFeedback.innerHTML = '<i class="fa-solid fa-check-circle"></i><span>NIS terverifikasi</span>';
                    } else {
                        this.classList.remove('success');
                        this.classList.add('error');
                        nisFeedback.className = 'input-feedback error';
                        nisFeedback.innerHTML = '<i class="fa-solid fa-exclamation-circle"></i><span>NIS terlalu pendek</span>';
                    }
                } else {
                    this.classList.remove('error', 'success');
                    nisFeedback.className = 'input-feedback info';
                    nisFeedback.innerHTML = '<i class="fa-solid fa-info-circle"></i><span>Contoh: <strong>2024001</strong></span>';
                }
            });

            // Auto focus to tanggal_lahir
            nisInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && this.value.trim() !== '') {
                    e.preventDefault();
                    tanggalLahirInput.focus();
                }
            });

            // Date Validation
            tanggalLahirInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
                
                if (this.value.length === 8) {
                    if (isValidDate(this.value)) {
                        this.classList.remove('error');
                        this.classList.add('success');
                        dateFeedback.className = 'input-feedback success';
                        dateFeedback.innerHTML = `<i class="fa-solid fa-check-circle"></i><span>Tanggal valid: ${formatDateDisplay(this.value)}</span>`;
                    } else {
                        this.classList.remove('success');
                        this.classList.add('error');
                        dateFeedback.className = 'input-feedback error';
                        dateFeedback.innerHTML = '<i class="fa-solid fa-exclamation-circle"></i><span>Tanggal tidak valid</span>';
                    }
                } else if (this.value.length > 0) {
                    this.classList.remove('error', 'success');
                    dateFeedback.className = 'input-feedback info';
                    dateFeedback.innerHTML = '<i class="fa-solid fa-info-circle"></i><span>Format: <strong>DDMMYYYY</strong> (Contoh: <strong>15082006</strong>)</span>';
                } else {
                    this.classList.remove('error', 'success');
                    dateFeedback.className = 'input-feedback info';
                    dateFeedback.innerHTML = '<i class="fa-solid fa-info-circle"></i><span>Format: <strong>DDMMYYYY</strong> (Contoh: <strong>15082006</strong>)</span>';
                }
            });

            function isValidDate(ddmmyyyy) {
                if (ddmmyyyy.length !== 8) return false;
                
                const day = parseInt(ddmmyyyy.substr(0, 2));
                const month = parseInt(ddmmyyyy.substr(2, 2));
                const year = parseInt(ddmmyyyy.substr(4, 4));
                
                if (month < 1 || month > 12) return false;
                if (day < 1 || day > 31) return false;
                if (year < 1900 || year > new Date().getFullYear()) return false;
                
                const daysInMonth = new Date(year, month, 0).getDate();
                if (day > daysInMonth) return false;
                
                return true;
            }

            function formatDateDisplay(ddmmyyyy) {
                const day = ddmmyyyy.substr(0, 2);
                const month = ddmmyyyy.substr(2, 2);
                const year = ddmmyyyy.substr(4, 4);
                
                const monthNames = [
                    'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                    'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
                ];
                
                return `${day} ${monthNames[parseInt(month) - 1]} ${year}`;
            }

            // ==================== ANTI SPAM ====================
            const COOLDOWN_DURATION = 10;
            const MAX_ATTEMPTS = 3;
            const LONG_COOLDOWN = 60;

            let attemptCount = 0;
            let lastAttemptTime = 0;
            let cooldownActive = false;

            function startCooldown(duration) {
                cooldownActive = true;
                const btn = document.getElementById('btnSubmit');
                const badge = document.getElementById('cooldownBadge');
                const timeSpan = document.getElementById('cooldownTime');
                
                btn.disabled = true;
                badge.style.display = 'flex';
                
                let timeLeft = duration;
                timeSpan.textContent = timeLeft;
                
                const interval = setInterval(() => {
                    timeLeft--;
                    timeSpan.textContent = timeLeft;
                    
                    if (timeLeft <= 0) {
                        clearInterval(interval);
                        cooldownActive = false;
                        btn.disabled = false;
                        badge.style.display = 'none';
                        if (duration === LONG_COOLDOWN) {
                            attemptCount = 0;
                        }
                    }
                }, 1000);
            }

            function checkSpam() {
                const now = Date.now();
                const timeSinceLastAttempt = (now - lastAttemptTime) / 1000;
                
                if (cooldownActive) return false;
                
                if (timeSinceLastAttempt < 30) {
                    attemptCount++;
                } else {
                    attemptCount = 1;
                }
                
                lastAttemptTime = now;
                
                if (attemptCount >= MAX_ATTEMPTS) {
                    showError('Terlalu banyak percobaan! Tunggu 1 menit.');
                    startCooldown(LONG_COOLDOWN);
                    return false;
                }
                
                return true;
            }

            function showError(message) {
                const alert = document.getElementById('errorAlert');
                const msgSpan = document.getElementById('errorMessage');
                msgSpan.textContent = message;
                alert.style.display = 'flex';
                
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 5000);
            }

            // ==================== FORM SUBMIT ====================
            const formLogin = document.getElementById('formLogin');
            const btnSubmit = document.getElementById('btnSubmit');

            formLogin.addEventListener('submit', function(e) {
                const nis = nisInput.value.trim();
                const tanggal = tanggalLahirInput.value.trim();
                
                // Validasi NIS
                if (nis === '' || nis.length < 4) {
                    e.preventDefault();
                    showError('NIS tidak valid! Mohon periksa kembali.');
                    nisInput.focus();
                    return false;
                }
                
                // Validasi Tanggal
                if (tanggal.length !== 8) {
                    e.preventDefault();
                    showError('Format tanggal lahir salah! Gunakan DDMMYYYY.');
                    tanggalLahirInput.focus();
                    return false;
                }
                
                if (!isValidDate(tanggal)) {
                    e.preventDefault();
                    showError('Tanggal lahir tidak valid! Periksa kembali.');
                    tanggalLahirInput.focus();
                    return false;
                }
                
                // Check spam
                if (!checkSpam()) {
                    e.preventDefault();
                    return false;
                }
            });
        }
    </script>

</body>
</html>