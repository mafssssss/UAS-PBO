<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Manajemen Bengkel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(255,255,255,0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.6s ease-out;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        header {
            text-align: center;
            margin-bottom: 50px;
        }
        .header-icon {
            font-size: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
            animation: bounce 2s ease-in-out infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        h1 {
            color: #2d3748;
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 15px;
        }
        .subtitle {
            color: #718096;
            font-size: 18px;
            margin-bottom: 30px;
        }
        .badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .info-box {
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            border: 2px solid #e2e8f0;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }
        .info-box::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 5px;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        }
        .info-box h2 {
            color: #2d3748;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .info-box h2 i {
            color: #667eea;
            font-size: 24px;
        }
        .info-box ul {
            list-style: none;
            padding: 0;
            display: grid;
            gap: 12px;
        }
        .info-box li {
            padding: 12px 16px;
            color: #4a5568;
            background: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
            border: 1px solid #e2e8f0;
        }
        .info-box li:hover {
            transform: translateX(8px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-color: #667eea;
        }
        .info-box li::before {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: white;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        .menu-card {
            background: white;
            padding: 35px 30px;
            border-radius: 16px;
            text-align: center;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }
        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }
        .menu-card:hover::before {
            transform: scaleX(1);
        }
        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
        }
        .menu-card.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .menu-card.active .card-icon {
            color: white !important;
        }
        .menu-card.active h3,
        .menu-card.active p {
            color: white !important;
        }
        .card-icon {
            font-size: 48px;
            margin-bottom: 20px;
            color: #667eea;
            transition: all 0.3s ease;
        }
        .menu-card:hover .card-icon {
            transform: scale(1.1) rotate(5deg);
        }
        .menu-card h3 {
            font-size: 22px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 12px;
        }
        .menu-card p {
            font-size: 15px;
            color: #718096;
            line-height: 1.6;
        }
        .menu-card .badge-status {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #48bb78;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .menu-card.disabled .badge-status {
            background: #cbd5e0;
        }
        footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 2px solid #e2e8f0;
            color: #718096;
            font-size: 14px;
        }
        @media (max-width: 768px) {
            .container { padding: 30px 20px; }
            h1 { font-size: 32px; }
            .menu-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="header-icon">
                <i class="fas fa-tools"></i>
            </div>
            <h1>🔧 Sistem Manajemen Bengkel</h1>
            <p class="subtitle">Aplikasi berbasis PHP OOP untuk mengelola data bengkel secara efisien</p>
            <div class="badge">
                <i class="fas fa-shield-check"></i> Powered by PHP OOP
            </div>
        </header>

       

        <div class="menu-grid">
            <a href="index.php?controller=kendaraan&action=index" class="menu-card active">
                <span class="badge-status">Ready</span>
                <div class="card-icon"><i class="fas fa-car"></i></div>
                <h3>Data Kendaraan</h3>
                <p>Kelola data kendaraan pelanggan dengan sistem CRUD lengkap</p>
            </a>

            <a href="index.php?controller=pelanggan&action=index" class="menu-card active">
                <span class="badge-status">Ready</span>
                <div class="card-icon"><i class="fas fa-users"></i></div>
                <h3>Data Pelanggan</h3>
                <p>Manajemen database pelanggan dan riwayat transaksi</p>
            </a>

            <a href="index.php?controller=order&action=index" class="menu-card active">
                <span class="badge-status">Ready</span>
                <div class="card-icon"><i class="fas fa-tools"></i></div>
                <h3>Order Service</h3>
                <p>Buat dan kelola order service kendaraan pelanggan</p>
            </a>

           

       
