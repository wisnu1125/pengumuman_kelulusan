<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<style>
    /* Override body untuk tema dark dramatic */
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%) !important;
        color: #1e293b;
        margin: 0;
        padding: 0;
        min-height: 100vh;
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
        background-image: 
            radial-gradient(circle at 20% 50%, rgba(64, 106, 175, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(18, 65, 112, 0.15) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }

    :root {
        --primary: #406AAF;         
        --primary-dark: #124170;    
        --primary-soft: #eef2ff;    
        --text-dark: #1e293b;       
        --text-grey: #64748b;       
        --success: #10b981;
        --success-glow: rgba(16, 185, 129, 0.5);
        --danger: #ef4444;
        --danger-glow: rgba(239, 68, 68, 0.5);
        --warning: #f59e0b;
        --warning-glow: rgba(245, 158, 11, 0.5);
        --white: #ffffff;
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-border: rgba(255, 255, 255, 0.98);
        --glass-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        --radius-std: 16px;
    }

    /* Initial countdown overlay - SUPER FLEXING */
    .initial-countdown-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 50%, #0f172a 100%);
        z-index: 99999;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        animation: overlayDisappear 0.8s ease 10s forwards;
        transition: background 0.6s ease;
    }

    @keyframes overlayDisappear {
        0% {
            opacity: 1;
            transform: scale(1);
        }
        100% {
            opacity: 0;
            transform: scale(1.5);
            visibility: hidden;
        }
    }

    /* Animated gradient background */
    .countdown-bg-gradient {
        position: absolute;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(circle at 30% 40%, rgba(64, 106, 175, 0.2) 0%, transparent 50%),
            radial-gradient(circle at 70% 60%, rgba(251, 191, 36, 0.15) 0%, transparent 50%);
        animation: gradientFloat 4s ease-in-out infinite;
    }

    @keyframes gradientFloat {
        0%, 100% { opacity: 0.4; transform: scale(1) rotate(0deg); }
        50% { opacity: 0.7; transform: scale(1.05) rotate(5deg); }
    }

    /* Main countdown content */
    .countdown-main-content {
        position: relative;
        z-index: 10;
        text-align: center;
    }

    .countdown-title {
        font-size: 16px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 50px;
        animation: fadeInUp 0.8s ease 0.3s backwards;
    }

    /* Static watermark above rotating brand */
    .countdown-static-watermark {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.5);
        margin-top: 20px;
        margin-bottom: 10px;
        animation: fadeInUp 0.8s ease 0.5s backwards;
    }

    /* The BIG number */
    .countdown-number-display {
        position: relative;
        margin: 40px 0;
    }

    .countdown-number {
        font-size: 160px;
        font-weight: 900;
        line-height: 1;
        color: #ffffff;
        text-shadow: 
            0 0 40px rgba(64, 106, 175, 1),
            0 0 80px rgba(64, 106, 175, 0.8),
            0 10px 40px rgba(0, 0, 0, 0.8);
        animation: numberPulseGlow 1s ease-in-out infinite;
        font-family: 'Poppins', sans-serif;
        position: relative;
        display: inline-block;
        transition: color 0.6s ease, text-shadow 0.6s ease;
    }

    @keyframes numberPulseGlow {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.08);
        }
    }

    /* Number reflection */
    .countdown-number::after {
        content: attr(data-number);
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        transform: scaleY(-1);
        opacity: 0.2;
        background: linear-gradient(to bottom, rgba(255, 255, 255, 0.3), transparent);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        filter: blur(2px);
    }

    /* Loading text */
    .countdown-loading-text {
        font-size: 14px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        background: linear-gradient(135deg, #fbbf24, #ffffff, #406AAF);
        background-size: 200% auto;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-top: 30px;
        animation: brandShimmer 3s linear infinite, brandSlideIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        min-height: 24px;
        position: relative;
        display: inline-block;
    }

    @keyframes brandShimmer {
        0% { background-position: 0% center; }
        100% { background-position: 200% center; }
    }

    @keyframes brandSlideIn {
        0% {
            opacity: 0;
            transform: translateY(20px) scale(0.8);
            filter: blur(10px);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0);
        }
    }

    .countdown-loading-text::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, #fbbf24, transparent);
        animation: underlineGlow 2s ease-in-out infinite;
    }

    @keyframes underlineGlow {
        0%, 100% {
            opacity: 0.5;
            transform: scaleX(0.5);
        }
        50% {
            opacity: 1;
            transform: scaleX(1);
            box-shadow: 0 0 20px rgba(251, 191, 36, 0.8);
        }
    }

    /* Progress bar */
    .countdown-progress-container {
        width: 300px;
        height: 4px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 2px;
        margin: 30px auto 0;
        overflow: hidden;
        position: relative;
    }

    .countdown-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #406AAF, #fbbf24, #10b981);
        background-size: 200% 100%;
        border-radius: 2px;
        animation: progressFill 10s linear forwards, gradientShift 2s ease-in-out infinite;
        box-shadow: 0 0 20px rgba(64, 106, 175, 0.8);
    }

    @keyframes progressFill {
        from { width: 0%; }
        to { width: 100%; }
    }

    @keyframes gradientShift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    /* WATERMARK - SUPER FLEXING */
    .countdown-watermark {
        position: absolute;
        bottom: 60px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 20;
        animation: watermarkEntrance 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1s backwards;
    }

    @keyframes watermarkEntrance {
        0% {
            opacity: 0;
            transform: translateX(-50%) translateY(50px) scale(0.5);
            filter: blur(10px);
        }
        100% {
            opacity: 1;
            transform: translateX(-50%) translateY(0) scale(1);
            filter: blur(0);
        }
    }

    .watermark-line-1 {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 6px;
        background: linear-gradient(90deg, #fbbf24, #ffffff, #fbbf24);
        background-size: 200% auto;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: goldShimmer 3s linear infinite;
        text-shadow: 0 0 30px rgba(251, 191, 36, 0.8);
    }

    @keyframes goldShimmer {
        0% { background-position: 0% center; }
        100% { background-position: 200% center; }
    }

    .watermark-line-2 {
        font-size: 14px;
        font-weight: 900;
        letter-spacing: 5px;
        color: #ffffff;
        text-shadow: 
            0 0 20px rgba(255, 255, 255, 0.8),
            0 0 40px rgba(64, 106, 175, 0.6),
            0 4px 10px rgba(0, 0, 0, 0.8);
        animation: textGlowPulse 2s ease-in-out infinite;
    }

    @keyframes textGlowPulse {
        0%, 100% {
            text-shadow: 
                0 0 20px rgba(255, 255, 255, 0.8),
                0 0 40px rgba(64, 106, 175, 0.6),
                0 4px 10px rgba(0, 0, 0, 0.8);
        }
        50% {
            text-shadow: 
                0 0 40px rgba(255, 255, 255, 1),
                0 0 80px rgba(64, 106, 175, 1),
                0 0 120px rgba(251, 191, 36, 0.6),
                0 4px 10px rgba(0, 0, 0, 1);
        }
    }

    .watermark-line-2 strong {
        color: #fbbf24;
        text-shadow: 
            0 0 20px rgba(251, 191, 36, 1),
            0 0 40px rgba(251, 191, 36, 0.8);
    }

    /* Particle burst effect */
    .countdown-particle {
        position: absolute;
        width: 6px;
        height: 6px;
        background: #ffffff;
        border-radius: 50%;
        opacity: 0;
        animation: particleBurst 1s ease-out infinite;
    }

    @keyframes particleBurst {
        0% {
            opacity: 1;
            transform: translate(0, 0) scale(1);
        }
        100% {
            opacity: 0;
            transform: translate(var(--tx), var(--ty)) scale(0);
        }
    }

    /* Generate particles around number */
    .countdown-particle:nth-child(1) { --tx: 100px; --ty: -100px; animation-delay: 0s; }
    .countdown-particle:nth-child(2) { --tx: -100px; --ty: -100px; animation-delay: 0.1s; }
    .countdown-particle:nth-child(3) { --tx: 100px; --ty: 100px; animation-delay: 0.2s; }
    .countdown-particle:nth-child(4) { --tx: -100px; --ty: 100px; animation-delay: 0.3s; }
    .countdown-particle:nth-child(5) { --tx: 0px; --ty: -120px; animation-delay: 0.15s; }
    .countdown-particle:nth-child(6) { --tx: 0px; --ty: 120px; animation-delay: 0.25s; }
    .countdown-particle:nth-child(7) { --tx: 120px; --ty: 0px; animation-delay: 0.05s; }
    .countdown-particle:nth-child(8) { --tx: -120px; --ty: 0px; animation-delay: 0.35s; }

    /* Mobile responsive for countdown */
    @media (max-width: 576px) {
        .countdown-title {
            font-size: 12px;
            letter-spacing: 2px;
            margin-bottom: 30px;
        }

        .countdown-number {
            font-size: 100px;
        }

        .countdown-static-watermark {
            font-size: 9px;
            letter-spacing: 1.5px;
            margin-top: 15px;
            margin-bottom: 8px;
        }

        .countdown-loading-text {
            font-size: 11px;
            letter-spacing: 2px;
            margin-top: 0;
        }

        .countdown-progress-container {
            width: 250px;
            height: 3px;
        }

        .countdown-watermark {
            bottom: 40px;
        }

        .watermark-line-1 {
            font-size: 9px;
            letter-spacing: 2px;
            margin-bottom: 4px;
        }

        .watermark-line-2 {
            font-size: 11px;
            letter-spacing: 3px;
        }

        .countdown-number-display {
            margin: 30px 0;
        }
    }
    .particles-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        animation: floatParticle 15s infinite;
    }

    .particle:nth-child(1) { left: 10%; animation-delay: 0s; animation-duration: 12s; }
    .particle:nth-child(2) { left: 20%; animation-delay: 2s; animation-duration: 14s; }
    .particle:nth-child(3) { left: 30%; animation-delay: 4s; animation-duration: 16s; }
    .particle:nth-child(4) { left: 40%; animation-delay: 1s; animation-duration: 13s; }
    .particle:nth-child(5) { left: 50%; animation-delay: 3s; animation-duration: 15s; }
    .particle:nth-child(6) { left: 60%; animation-delay: 5s; animation-duration: 17s; }
    .particle:nth-child(7) { left: 70%; animation-delay: 2s; animation-duration: 14s; }
    .particle:nth-child(8) { left: 80%; animation-delay: 4s; animation-duration: 16s; }
    .particle:nth-child(9) { left: 90%; animation-delay: 1s; animation-duration: 13s; }

    @keyframes floatParticle {
        0% {
            transform: translateY(100vh) scale(0);
            opacity: 0;
        }
        10% {
            opacity: 1;
        }
        90% {
            opacity: 1;
        }
        100% {
            transform: translateY(-100vh) scale(1);
            opacity: 0;
        }
    }

    /* Main wrapper */
    .result-wrapper {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 520px;
        margin: 0 auto;
    }

    /* Content reveal animation */
    @keyframes contentReveal {
        0% { 
            opacity: 0; 
            transform: translateY(50px) scale(0.95); 
            filter: blur(10px); 
        }
        100% { 
            opacity: 1; 
            transform: translateY(0) scale(1); 
            filter: blur(0); 
        }
    }

    .content-area {
        width: 100%;
        animation: contentReveal 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    /* Header section */
    .result-header {
        text-align: center;
        margin-bottom: 32px;
        position: relative;
    }

    /* Spotlight effect */
    .result-header::before {
        content: '';
        position: absolute;
        top: -100px;
        left: 50%;
        transform: translateX(-50%);
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(64, 106, 175, 0.3) 0%, transparent 70%);
        filter: blur(40px);
        animation: pulseSpotlight 3s ease-in-out infinite;
        pointer-events: none;
    }

    @keyframes pulseSpotlight {
        0%, 100% { opacity: 0.5; transform: translateX(-50%) scale(1); }
        50% { opacity: 0.8; transform: translateX(-50%) scale(1.2); }
    }

    .logo-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 90px;
        height: 90px;
        background: linear-gradient(135deg, var(--white) 0%, #f8fafc 100%);
        border-radius: 24px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        box-shadow: 
            0 20px 60px rgba(18, 65, 112, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.8);
        margin: 0 auto 24px;
        animation: logoEntrance 1.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        position: relative;
        z-index: 1;
    }

    @keyframes logoEntrance {
        0% {
            opacity: 0;
            transform: scale(0) rotate(-180deg);
            filter: blur(20px);
        }
        60% {
            transform: scale(1.15) rotate(10deg);
        }
        100% {
            opacity: 1;
            transform: scale(1) rotate(0deg);
            filter: blur(0);
        }
    }

    .logo-wrapper::after {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 24px;
        background: linear-gradient(135deg, rgba(64, 106, 175, 0.5), rgba(18, 65, 112, 0.5));
        z-index: -1;
        animation: rotateBorder 4s linear infinite;
        opacity: 0.6;
    }

    @keyframes rotateBorder {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .logo-img {
        width: 75%;
        height: 75%;
        object-fit: contain;
    }

    .result-title {
        font-size: 22px;
        font-weight: 900;
        color: var(--white);
        letter-spacing: -0.3px;
        margin-bottom: 12px;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        animation: titleSlideIn 1s cubic-bezier(0.16, 1, 0.3, 1) 0.3s backwards;
    }

    @keyframes titleSlideIn {
        from {
            opacity: 0;
            transform: translateY(-30px);
            filter: blur(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
            filter: blur(0);
        }
    }

    .result-subtitle {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.9);
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        padding: 8px 16px;
        border-radius: 20px;
        display: inline-block;
        border: 1px solid rgba(255, 255, 255, 0.2);
        animation: subtitlePop 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.5s backwards;
    }

    @keyframes subtitlePop {
        0% {
            opacity: 0;
            transform: scale(0.5);
        }
        70% {
            transform: scale(1.1);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Student data card */
    .student-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 2px solid rgba(255, 255, 255, 0.5);
        border-radius: var(--radius-std);
        padding: 24px;
        margin: 32px 0;
        box-shadow: var(--glass-shadow);
        animation: cardSlideUp 1s cubic-bezier(0.16, 1, 0.3, 1) 0.7s backwards;
        position: relative;
        overflow: hidden;
    }

    @keyframes cardSlideUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .student-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        animation: cardShine 3s infinite;
    }

    @keyframes cardShine {
        0% { left: -100%; }
        50%, 100% { left: 100%; }
    }

    .data-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .data-row:last-child {
        border-bottom: none;
    }

    .data-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 16px;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(18, 65, 112, 0.3);
    }

    .data-info {
        flex: 1;
    }

    .data-label {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--text-grey);
        font-weight: 700;
        margin-bottom: 4px;
        display: block;
    }

    .data-value {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }

    /* Status reveal container - DRAMATIC */
    .status-reveal-container {
        position: relative;
        margin: 32px 0;
        animation: statusContainerEntry 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1s backwards;
    }

    @keyframes statusContainerEntry {
        from {
            opacity: 0;
            transform: scale(0.8);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Decrypting overlay - MORE DRAMATIC */
    .decrypting-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--primary-dark), #0f172a);
        border-radius: var(--radius-std);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 10;
        animation: decryptFadeOut 0.8s ease 13s forwards;
        overflow: hidden;
    }

    @keyframes decryptFadeOut {
        0% {
            opacity: 1;
            transform: scale(1);
            filter: blur(0);
        }
        100% {
            opacity: 0;
            transform: scale(1.3);
            filter: blur(20px);
            visibility: hidden;
        }
    }

    /* Scanning line effect */
    .scan-line {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.8), transparent);
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.8);
        animation: scanning 1.5s linear infinite;
    }

    @keyframes scanning {
        0% { top: 0%; }
        100% { top: 100%; }
    }

    /* Matrix rain effect */
    .matrix-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0.1;
        overflow: hidden;
    }

    .decrypt-icon {
        font-size: 48px;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 20px;
        animation: iconPulse 1s ease-in-out infinite;
        position: relative;
        z-index: 2;
    }

    @keyframes iconPulse {
        0%, 100% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(1.15);
            opacity: 0.8;
        }
    }

    .decrypt-text {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.9);
        animation: textBlink 1.5s infinite;
        position: relative;
        z-index: 2;
    }

    @keyframes textBlink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }

    .decrypt-progress {
        margin-top: 16px;
        width: 200px;
        height: 4px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 2px;
        overflow: hidden;
        position: relative;
        z-index: 2;
    }

    .decrypt-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.8), transparent);
        animation: progressLoad 3s ease-in-out;
    }

    @keyframes progressLoad {
        from { width: 0%; }
        to { width: 100%; }
    }

    /* Status content - THE BIG REVEAL */
    .status-content {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: var(--radius-std);
        padding: 48px 32px;
        text-align: center;
        position: relative;
        overflow: hidden;
        border: 3px solid;
    }

    .status-pre-text {
        font-size: 11px;
        font-weight: 700;
        color: var(--text-grey);
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-bottom: 24px;
        opacity: 0;
        animation: revealPreText 1s cubic-bezier(0.16, 1, 0.3, 1) 13.2s forwards;
    }

    @keyframes revealPreText {
        0% {
            opacity: 0;
            transform: translateY(-20px);
            filter: blur(5px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
            filter: blur(0);
        }
    }

    .status-badge {
        font-size: 52px;
        font-weight: 900;
        letter-spacing: 2px;
        margin: 0 0 16px 0;
        line-height: 1;
        opacity: 0;
        animation: revealBadge 1.2s cubic-bezier(0.17, 0.89, 0.32, 1.28) 13.4s forwards;
    }

    @keyframes revealBadge {
        0% {
            opacity: 0;
            transform: scale(0.3) rotate(-10deg);
            filter: blur(20px);
        }
        60% {
            transform: scale(1.2) rotate(5deg);
        }
        100% {
            opacity: 1;
            transform: scale(1) rotate(0deg);
            filter: blur(0);
        }
    }

    .status-badge i {
        display: inline-block;
        animation: iconBounce 0.6s ease 14.6s;
    }

    @keyframes iconBounce {
        0%, 100% { transform: scale(1); }
        25% { transform: scale(1.3); }
        50% { transform: scale(0.9); }
        75% { transform: scale(1.1); }
    }

    .status-desc {
        font-size: 14px;
        font-weight: 600;
        line-height: 1.6;
        max-width: 400px;
        margin: 0 auto;
        opacity: 0;
        animation: revealDesc 1s cubic-bezier(0.16, 1, 0.3, 1) 13.6s forwards;
    }

    @keyframes revealDesc {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Confetti animation for LULUS */
    .confetti {
        position: absolute;
        width: 10px;
        height: 10px;
        background: var(--success);
        opacity: 0;
        animation: confettiFall 3s linear infinite;
    }

    @keyframes confettiFall {
        0% {
            opacity: 1;
            transform: translateY(-100%) rotate(0deg);
        }
        100% {
            opacity: 0;
            transform: translateY(500%) rotate(720deg);
        }
    }

    /* Status variants */
    .status-lulus {
        border-color: var(--success);
        box-shadow: 
            inset 0 0 80px var(--success-glow),
            0 20px 60px rgba(16, 185, 129, 0.4);
    }

    .status-lulus .status-badge {
        color: var(--success);
        animation: revealBadge 1.2s cubic-bezier(0.17, 0.89, 0.32, 1.28) 13.4s forwards,
                   textGlow 2s ease-in-out 15s infinite;
    }

    @keyframes textGlow {
        0%, 100% {
            text-shadow: 0 0 20px currentColor, 0 0 40px currentColor;
        }
        50% {
            text-shadow: 0 0 40px currentColor, 0 0 80px currentColor, 0 0 120px currentColor;
        }
    }

    .status-lulus .status-desc {
        color: #065f46;
    }

    .status-gagal {
        border-color: var(--danger);
        box-shadow: 
            inset 0 0 80px var(--danger-glow),
            0 20px 60px rgba(239, 68, 68, 0.4);
    }

    .status-gagal .status-badge {
        color: var(--danger);
        animation: revealBadge 1.2s cubic-bezier(0.17, 0.89, 0.32, 1.28) 13.4s forwards,
                   textGlow 2s ease-in-out 15s infinite;
    }

    .status-gagal .status-desc {
        color: #991b1b;
    }

    .status-syarat {
        border-color: var(--warning);
        box-shadow: 
            inset 0 0 80px var(--warning-glow),
            0 20px 60px rgba(245, 158, 11, 0.4);
    }

    .status-syarat .status-badge {
        color: var(--warning);
        animation: revealBadge 1.2s cubic-bezier(0.17, 0.89, 0.32, 1.28) 13.4s forwards,
                   textGlow 2s ease-in-out 15s infinite;
    }

    .status-syarat .status-desc {
        color: #92400e;
    }

    /* Notes section */
    .notes-box {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 2px solid rgba(64, 106, 175, 0.3);
        border-radius: var(--radius-std);
        padding: 24px;
        margin: 32px 0;
        opacity: 0;
        animation: fadeSlideUp 0.8s ease 14s forwards;
    }

    @keyframes fadeSlideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .notes-title {
        font-size: 12px;
        font-weight: 800;
        color: var(--primary-dark);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .notes-title i {
        color: var(--primary);
        font-size: 14px;
    }

    .notes-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .notes-list li {
        font-size: 12px;
        color: var(--text-dark);
        line-height: 1.7;
        margin-bottom: 10px;
        padding-left: 24px;
        position: relative;
        font-weight: 500;
    }

    .notes-list li::before {
        content: '\f054';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        left: 0;
        top: 2px;
        color: var(--primary);
        font-size: 10px;
    }

    /* Action buttons */
    .action-group {
        display: flex;
        gap: 12px;
        opacity: 0;
        animation: fadeSlideUp 0.8s ease 14.2s forwards;
        margin: 32px 0;
    }

    .btn-action {
        flex: 1;
        padding: 16px;
        border: none;
        border-radius: var(--radius-std);
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.5px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }

    .btn-action::before {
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

    .btn-action:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-print {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        color: var(--white);
        box-shadow: 0 10px 30px rgba(18, 65, 112, 0.4);
    }

    .btn-print:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 40px rgba(18, 65, 112, 0.5);
    }

    .btn-logout {
        background: rgba(255, 255, 255, 0.95);
        color: var(--text-dark);
        border: 2px solid rgba(0, 0, 0, 0.1);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .btn-logout:hover {
        color: var(--danger);
        border-color: var(--danger);
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(239, 68, 68, 0.2);
    }

    .btn-action i,
    .btn-action span {
        position: relative;
        z-index: 1;
    }

    /* Footer */
    .footer-text {
        text-align: center;
        font-size: 10px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.6);
        letter-spacing: 1px;
        opacity: 0;
        animation: fadeSlideUp 0.8s ease 14.4s forwards;
    }

    .footer-text i {
        color: var(--primary-soft);
        margin-right: 4px;
    }

    .footer-text strong {
        color: rgba(255, 255, 255, 0.9);
    }

    /* Print styles */
    @media print {
        body {
            background: white !important;
            color: #000 !important;
        }
        body::before,
        .particles-bg,
        .decrypting-overlay,
        .action-group,
        .footer-text {
            display: none !important;
        }
        .result-wrapper {
            padding: 0;
            max-width: 100%;
        }
        .logo-wrapper,
        .student-card,
        .status-content,
        .notes-box,
        .status-badge,
        .status-desc,
        .status-pre-text {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
            box-shadow: none !important;
            text-shadow: none !important;
        }
        .student-card,
        .status-content,
        .notes-box {
            border: 2px solid #000 !important;
            background: white !important;
        }
        .status-badge {
            color: #000 !important;
        }
        .result-title,
        .result-subtitle {
            color: #000 !important;
            text-shadow: none !important;
        }
        .logo-wrapper::after {
            display: none;
        }
    }

    /* Mobile responsive */
    @media (max-width: 576px) {
        .result-wrapper {
            padding: 30px 16px;
        }

        .logo-wrapper {
            width: 75px;
            height: 75px;
            margin-bottom: 20px;
        }

        .result-title {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .result-subtitle {
            font-size: 10px;
            padding: 6px 12px;
        }

        .student-card {
            padding: 20px;
            margin: 24px 0;
        }

        .data-icon {
            width: 36px;
            height: 36px;
            font-size: 14px;
        }

        .data-label {
            font-size: 9px;
        }

        .data-value {
            font-size: 13px;
        }

        .status-content {
            padding: 36px 24px;
        }

        .status-pre-text {
            font-size: 10px;
            margin-bottom: 20px;
        }

        .status-badge {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .status-desc {
            font-size: 12px;
        }

        .decrypt-icon {
            font-size: 36px;
            margin-bottom: 16px;
        }

        .decrypt-text {
            font-size: 11px;
        }

        .notes-box {
            padding: 20px;
            margin: 24px 0;
        }

        .notes-title {
            font-size: 11px;
            margin-bottom: 14px;
        }

        .notes-list li {
            font-size: 11px;
            padding-left: 20px;
        }

        .action-group {
            flex-direction: column;
            gap: 10px;
            margin: 24px 0;
        }

        .btn-action {
            padding: 14px;
            font-size: 12px;
        }

        .footer-text {
            font-size: 9px;
        }
    }
</style>

<!-- Initial Countdown Overlay - SUPER FLEXING -->
<div class="initial-countdown-overlay" id="initialCountdown">
    <!-- Animated background -->
    <div class="countdown-bg-gradient"></div>
    
    <!-- Main content -->
    <div class="countdown-main-content">
        <div class="countdown-title">Memuat Hasil Kelulusan</div>
        
        <div class="countdown-number-display">
            <div class="countdown-number" id="countdownNumber" data-number="10">10</div>
        </div>
        
        <div class="countdown-static-watermark">ENGINE BY DOUBLEU.ID</div>
        
        <div class="countdown-loading-text" id="brandText">CRAFTED BY DOUBLEU.ID</div>
        
        <div class="countdown-progress-container">
            <div class="countdown-progress-bar"></div>
        </div>
    </div>
    
    <!-- WATERMARK - SUPER FLEXING -->
    <div class="countdown-watermark">
        
        <div class="watermark-line-2">SISTEM <strong>KELULUSAN</strong></div>
    </div>
</div>

<!-- Floating particles background -->
<div class="particles-bg">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>

<div class="result-wrapper">
    <div class="content-area">
        
        <!-- Header -->
        <div class="result-header">
            <div class="logo-wrapper">
                <img src="<?= base_url('assets/img/logoavatar.png') ?>" alt="Logo" class="logo-img">
            </div>
            <h2 class="result-title">Pengumuman Kelulusan Resmi</h2>
            <div class="result-subtitle">SMPIT Wahdatul Ummah</div>
            <div class="result-subtitle" style="margin-top: 8px;">Tahun Ajaran <?= date('Y')-1 ?>/<?= date('Y') ?></div>
        </div>

        <!-- Student Data Card -->
        <div class="student-card">
            <div class="data-row">
                <div class="data-icon">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <div class="data-info">
                    <span class="data-label">Nama Lengkap</span>
                    <h4 class="data-value"><?= htmlspecialchars($siswa['nama']) ?></h4>
                </div>
            </div>
            <div class="data-row">
                <div class="data-icon">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <div class="data-info">
                    <span class="data-label">Nomor Induk Siswa</span>
                    <h4 class="data-value"><?= htmlspecialchars($siswa['nis']) ?></h4>
                </div>
            </div>
        </div>

        <?php 
            $statusClass = '';
            $statusText = '';
            $statusDesc = '';
            $iconClass = '';
            
            if ($siswa['status'] === 'lulus') {
                $statusClass = 'status-lulus';
                $statusText = 'LULUS';
                $statusDesc = 'Selamat! Anda telah dinyatakan lulus dan berhak melanjutkan ke jenjang pendidikan selanjutnya.';
                $iconClass = 'fa-circle-check';
            } elseif ($siswa['status'] === 'tidak_lulus') {
                $statusClass = 'status-gagal';
                $statusText = 'TIDAK LULUS';
                $statusDesc = 'Mohon hubungi pihak sekolah untuk informasi lebih lanjut mengenai langkah yang dapat ditempuh.';
                $iconClass = 'fa-circle-xmark';
            } else {
                $statusClass = 'status-syarat';
                $statusText = 'LULUS BERSYARAT';
                $statusDesc = 'Anda dinyatakan lulus dengan ketentuan khusus yang harus dipenuhi sesuai keterangan di bawah.';
                $iconClass = 'fa-triangle-exclamation';
            }
        ?>

        <!-- Status Reveal Container -->
        <div class="status-reveal-container">
            <!-- Decrypting overlay -->
            <div class="decrypting-overlay">
                <div class="scan-line"></div>
                <i class="fa-solid fa-microchip decrypt-icon"></i>
                <div class="decrypt-text">Memproses Keputusan...</div>
                <div class="decrypt-progress">
                    <div class="decrypt-progress-bar"></div>
                </div>
            </div>

            <!-- Actual status content -->
            <div class="status-content <?= $statusClass ?>">
                <div class="status-pre-text">Berdasarkan Keputusan Dewan Guru, Dengan Ini Dinyatakan:</div>
                <h1 class="status-badge">
                    <i class="fa-solid <?= $iconClass ?>"></i> <?= $statusText ?>
                </h1>
                <p class="status-desc"><?= $statusDesc ?></p>

                <?php if ($siswa['status'] === 'lulus'): ?>
                    <!-- Confetti particles untuk LULUS -->
                    <div class="confetti" style="left: 10%; animation-delay: 15s;"></div>
                    <div class="confetti" style="left: 20%; animation-delay: 15.2s;"></div>
                    <div class="confetti" style="left: 30%; animation-delay: 15.4s;"></div>
                    <div class="confetti" style="left: 40%; animation-delay: 15.1s;"></div>
                    <div class="confetti" style="left: 50%; animation-delay: 15.3s;"></div>
                    <div class="confetti" style="left: 60%; animation-delay: 15.5s;"></div>
                    <div class="confetti" style="left: 70%; animation-delay: 15.2s;"></div>
                    <div class="confetti" style="left: 80%; animation-delay: 15.4s;"></div>
                    <div class="confetti" style="left: 90%; animation-delay: 15.1s;"></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Notes (if any) -->
        <?php if (!empty($keterangan_list)): ?>
            <div class="notes-box">
                <div class="notes-title">
                    <i class="fa-solid fa-clipboard-list"></i>
                    Catatan Tambahan
                </div>
                <ul class="notes-list">
                    <?php foreach ($keterangan_list as $ket): ?>
                        <li><?= nl2br(htmlspecialchars($ket['isi_keterangan'])) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Action buttons -->
        <div class="action-group">
            <a href="<?= base_url('logout') ?>" class="btn-action btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Keluar Sistem</span>
            </a>
            <button onclick="window.print()" class="btn-action btn-print">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Surat Keterangan</span>
            </button>
        </div>

        <!-- Footer -->
        <div class="footer-text">
            <i class="fa-solid fa-shield-halved"></i>
            Sistem Informasi Kelulusan Resmi © <?= date('Y') ?> | <strong>SMPIT Wahdatul Ummah</strong>
        </div>

    </div>
</div>

<script>
// Initial Countdown 10 Seconds
(function() {
    const countdownNumberEl = document.getElementById('countdownNumber');
    const brandTextEl = document.getElementById('brandText');
    const overlayEl = document.getElementById('initialCountdown');
    
    // Array of flexing brand messages
    const brandMessages = [
        'CRAFTED BY DOUBLEU.ID',
        'PRECISION IN EVERY LINE',
        'PREMIUM WEB SOLUTIONS',
        'INNOVATION & EXCELLENCE',
        'NEXT LEVEL SYSTEMS',
        'SMARTER. FASTER. BETTER.',
        'STRUCTURED TO GROW',
        'DESIGNED TO WIN',
        'BUILDING THE FUTURE',
        'POWERED BY EXPERTISE'
    ];
    
    // Array of background gradients
    const backgroundGradients = [
        'linear-gradient(135deg, #0a0e27 0%, #1a1f3a 50%, #0f172a 100%)', // Deep Blue
        'linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #1e3a8a 100%)', // Royal Purple Blue
        'linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%)', // Ocean Blue
        'linear-gradient(135deg, #713f12 0%, #92400e 50%, #78350f 100%)', // Bronze Gold
        'linear-gradient(135deg, #831843 0%, #9f1239 50%, #be123c 100%)', // Deep Rose
        'linear-gradient(135deg, #164e63 0%, #155e75 50%, #0e7490 100%)', // Teal
        'linear-gradient(135deg, #065f46 0%, #047857 50%, #059669 100%)', // Emerald
        'linear-gradient(135deg, #7c2d12 0%, #9a3412 50%, #c2410c 100%)', // Rust Orange
        'linear-gradient(135deg, #3f3f46 0%, #52525b 50%, #71717a 100%)', // Steel Gray
        'linear-gradient(135deg, #4c1d95 0%, #5b21b6 50%, #6d28d9 100%)'  // Royal Purple
    ];
    
    // Array of number colors matching each background
    const numberColors = [
        { color: '#ffffff', shadow: '0 0 40px rgba(64, 106, 175, 1), 0 0 80px rgba(64, 106, 175, 0.8), 0 10px 40px rgba(0, 0, 0, 0.8)' },
        { color: '#a5b4fc', shadow: '0 0 40px rgba(165, 180, 252, 1), 0 0 80px rgba(129, 140, 248, 0.8), 0 10px 40px rgba(0, 0, 0, 0.8)' },
        { color: '#93c5fd', shadow: '0 0 40px rgba(147, 197, 253, 1), 0 0 80px rgba(96, 165, 250, 0.8), 0 10px 40px rgba(0, 0, 0, 0.8)' },
        { color: '#fbbf24', shadow: '0 0 40px rgba(251, 191, 36, 1), 0 0 80px rgba(245, 158, 11, 0.8), 0 10px 40px rgba(0, 0, 0, 0.8)' },
        { color: '#fda4af', shadow: '0 0 40px rgba(253, 164, 175, 1), 0 0 80px rgba(251, 113, 133, 0.8), 0 10px 40px rgba(0, 0, 0, 0.8)' },
        { color: '#67e8f9', shadow: '0 0 40px rgba(103, 232, 249, 1), 0 0 80px rgba(34, 211, 238, 0.8), 0 10px 40px rgba(0, 0, 0, 0.8)' },
        { color: '#6ee7b7', shadow: '0 0 40px rgba(110, 231, 183, 1), 0 0 80px rgba(52, 211, 153, 0.8), 0 10px 40px rgba(0, 0, 0, 0.8)' },
        { color: '#fdba74', shadow: '0 0 40px rgba(253, 186, 116, 1), 0 0 80px rgba(251, 146, 60, 0.8), 0 10px 40px rgba(0, 0, 0, 0.8)' },
        { color: '#d4d4d8', shadow: '0 0 40px rgba(212, 212, 216, 1), 0 0 80px rgba(161, 161, 170, 0.8), 0 10px 40px rgba(0, 0, 0, 0.8)' },
        { color: '#c4b5fd', shadow: '0 0 40px rgba(196, 181, 253, 1), 0 0 80px rgba(167, 139, 250, 0.8), 0 10px 40px rgba(0, 0, 0, 0.8)' }
    ];
    
    let counter = 10;
    let messageIndex = 0;
    
    // Set initial background
    overlayEl.style.background = backgroundGradients[0];
    
    // Update countdown, brand text, background color, dan number color setiap detik
    const interval = setInterval(() => {
        counter--;
        
        if (counter > 0) {
            // Update countdown number
            countdownNumberEl.textContent = counter;
            countdownNumberEl.setAttribute('data-number', counter);
            
            // Trigger re-animation countdown number
            countdownNumberEl.style.animation = 'none';
            setTimeout(() => {
                countdownNumberEl.style.animation = null;
            }, 10);
            
            // Update brand text dengan animasi
            messageIndex = (messageIndex + 1) % brandMessages.length;
            brandTextEl.style.animation = 'none';
            brandTextEl.offsetHeight; // Trigger reflow
            setTimeout(() => {
                brandTextEl.textContent = brandMessages[messageIndex];
                brandTextEl.style.animation = null;
            }, 50);
            
            // Update background color
            overlayEl.style.background = backgroundGradients[messageIndex];
            
            // Update number color and shadow
            countdownNumberEl.style.color = numberColors[messageIndex].color;
            countdownNumberEl.style.textShadow = numberColors[messageIndex].shadow;
            
        } else {
            clearInterval(interval);
            countdownNumberEl.textContent = '0';
            countdownNumberEl.setAttribute('data-number', '0');
        }
    }, 1000);
})();
</script>

<?= $this->endSection() ?>