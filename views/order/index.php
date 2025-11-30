<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Service</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container { 
            max-width: 1400px; 
            margin: 0 auto; 
            background: white; 
            padding: 40px; 
            border-radius: 16px; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        h1 { color: #2d3748; font-size: 32px; font-weight: 700; display: flex; align-items: center; gap: 12px; }
        .btn { 
            padding: 12px 24px; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; 
            text-decoration: none; 
            border-radius: 8px; 
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4); }
        .btn-secondary { background: #6c757d; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; border-radius: 8px; overflow: hidden; }
        th, td { padding: 16px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; text-transform: uppercase; font-size: 13px; }
        tr:hover { background: #f7fafc; }
        .badge { display: inline-block; padding: 6px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .badge-menunggu { background: #fef3c7; color: #92400e; }
        .badge-proses { background: #dbeafe; color: #1e40af; }
        .badge-selesai { background: #d1fae5; color: #065f46; }
        .alert { padding: 16px 20px; margin-bottom: 24px; border-radius: 8px; display: flex; align-items: center; gap: 12px; }
        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
        .empty-state { text-align: center; padding: 60px 20px; color: #64748b; }
        .empty-state i { font-size: 64px; margin-bottom: 20px; opacity: 0.3; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-tools"></i> Order Service</h1>
            <div>
                <a href="index.php?controller=order&action=create" class="btn">
                    <i class="fas fa-plus"></i> Buat Order Baru
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>Order service berhasil dibuat!</span>
            </div>
        <?php endif; ?>

        <?php if (empty($data)): ?>
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <h3>Belum ada order service</h3>
                <p>Klik tombol "Buat Order Baru" untuk membuat order service</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>No Order</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Mekanik</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $row): ?>
                        <tr>
                            <td><strong>#<?= str_pad($row['id'], 5, '0', STR_PAD_LEFT) ?></strong></td>
                            <td><?= date('d M Y H:i', strtotime($row['tanggal'])) ?></td>
                            <td><i class="fas fa-user" style="color: #667eea;"></i> <?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                            <td><i class="fas fa-car" style="color: #667eea;"></i> <?= htmlspecialchars($row['nomor_polisi']) ?></td>
                            <td><i class="fas fa-user-tie" style="color: #667eea;"></i> <?= htmlspecialchars($row['nama_mekanik']) ?></td>
                            <td><strong>Rp <?= number_format($row['total_biaya'], 0, ',', '.') ?></strong></td>
                            <td><span class="badge badge-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
