<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Order Service</title>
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
            max-width: 800px; 
            margin: 0 auto; 
            background: white; 
            padding: 40px; 
            border-radius: 16px; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 { color: #2d3748; margin-bottom: 30px; font-size: 28px; display: flex; align-items: center; gap: 12px; }
        .form-group { margin-bottom: 24px; }
        label { display: block; margin-bottom: 8px; color: #2d3748; font-weight: 600; font-size: 14px; }
        select, input { 
            width: 100%; 
            padding: 12px 16px; 
            border: 2px solid #e2e8f0; 
            border-radius: 8px; 
            font-size: 15px;
            transition: all 0.3s ease;
        }
        select:focus, input:focus { outline: none; border-color: #667eea; box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1); }
        .btn { 
            padding: 14px 28px; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4); }
        .btn-secondary { background: #e2e8f0; color: #2d3748; margin-left: 12px; text-decoration: none; }
        .btn-add { background: #10b981; padding: 8px 16px; font-size: 14px; margin-top: 12px; }
        .layanan-item { background: #f7fafc; padding: 16px; border-radius: 8px; margin-bottom: 12px; border: 1px solid #e2e8f0; }
        .layanan-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 12px; }
        .error { color: #ef4444; font-size: 13px; margin-top: 6px; }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-file-alt"></i> Buat Order Service Baru</h1>

        <form method="POST" action="index.php?controller=order&action=store">
            <div class="form-group">
                <label for="pelanggan_id"><i class="fas fa-user"></i> Pelanggan</label>
                <select name="pelanggan_id" id="pelanggan_id" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php foreach ($dataPelanggan as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['pelanggan_id'])): ?>
                    <div class="error"><?= $errors['pelanggan_id'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="kendaraan_id"><i class="fas fa-car"></i> Kendaraan</label>
                <select name="kendaraan_id" id="kendaraan_id" required>
                    <option value="">-- Pilih Kendaraan --</option>
                    <?php foreach ($dataKendaraan as $k): ?>
                        <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nomor_polisi']) ?> - <?= $k['merk'] ?> <?= $k['model'] ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['kendaraan_id'])): ?>
                    <div class="error"><?= $errors['kendaraan_id'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="mekanik_id"><i class="fas fa-user-tie"></i> Mekanik</label>
                <select name="mekanik_id" id="mekanik_id" required>
                    <option value="">-- Pilih Mekanik --</option>
                    <?php foreach ($dataMekanik as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nama']) ?> - <?= $m['spesialisasi'] ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['mekanik_id'])): ?>
                    <div class="error"><?= $errors['mekanik_id'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label><i class="fas fa-wrench"></i> Layanan Service</label>
                <div id="layanan-container">
                    <div class="layanan-item">
                        <div class="layanan-grid">
                            <select name="layanan_id[]" class="layanan-select" required>
                                <option value="">-- Pilih Layanan --</option>
                                <?php foreach ($dataLayanan as $l): ?>
                                    <option value="<?= $l['id'] ?>" data-harga="<?= $l['harga_dasar'] ?>">
                                        <?= htmlspecialchars($l['nama_layanan']) ?> - Rp <?= number_format($l['harga_dasar'], 0, ',', '.') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="number" name="qty[]" value="1" min="1" placeholder="Qty" required>
                            <input type="hidden" name="harga[]" class="harga-hidden">
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-add" onclick="tambahLayanan()">
                    <i class="fas fa-plus"></i> Tambah Layanan
                </button>
            </div>

            <div style="margin-top: 32px;">
                <button type="submit" class="btn">
                    <i class="fas fa-save"></i> Buat Order
                </button>
                <a href="index.php?controller=order&action=index" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('layanan-select')) {
                const selected = e.target.options[e.target.selectedIndex];
                const harga = selected.getAttribute('data-harga');
                const container = e.target.closest('.layanan-item');
                container.querySelector('.harga-hidden').value = harga;
            }
        });

        function tambahLayanan() {
            const container = document.getElementById('layanan-container');
            const item = container.querySelector('.layanan-item').cloneNode(true);
            item.querySelectorAll('select, input').forEach(el => el.value = '');
            item.querySelector('input[type="number"]').value = 1;
            container.appendChild(item);
        }
    </script>
</body>
</html>
