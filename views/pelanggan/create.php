<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan</title>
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
            max-width: 600px; 
            margin: 0 auto; 
            background: white; 
            padding: 40px; 
            border-radius: 16px; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 { 
            color: #2d3748; 
            margin-bottom: 30px;
            font-size: 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .form-group { margin-bottom: 24px; }
        label { 
            display: block; 
            margin-bottom: 8px; 
            color: #2d3748; 
            font-weight: 600;
            font-size: 14px;
        }
        input, textarea { 
            width: 100%; 
            padding: 12px 16px; 
            border: 2px solid #e2e8f0; 
            border-radius: 8px; 
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: inherit;
        }
        input:focus, textarea:focus { 
            outline: none; 
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        textarea { resize: vertical; min-height: 100px; }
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
        .btn:hover { 
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary { 
            background: #e2e8f0;
            color: #2d3748;
            margin-left: 12px;
            text-decoration: none;
        }
        .error { 
            color: #ef4444; 
            font-size: 13px; 
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-user-plus"></i> Tambah Pelanggan Baru</h1>

        <form method="POST" action="index.php?controller=pelanggan&action=store">
            <div class="form-group">
                <label for="nama"><i class="fas fa-user"></i> Nama Lengkap</label>
                <input type="text" name="nama" id="nama" value="<?= $_POST['nama'] ?? '' ?>" placeholder="Masukkan nama lengkap" required autofocus>
                <?php if (isset($errors['nama'])): ?>
                    <div class="error"><i class="fas fa-exclamation-circle"></i> <?= $errors['nama'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="no_hp"><i class="fas fa-phone"></i> Nomor HP</label>
                <input type="text" name="no_hp" id="no_hp" value="<?= $_POST['no_hp'] ?? '' ?>" placeholder="08xxxxxxxxxx" pattern="[0-9]{10,13}" required>
                <?php if (isset($errors['no_hp'])): ?>
                    <div class="error"><i class="fas fa-exclamation-circle"></i> <?= $errors['no_hp'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="alamat"><i class="fas fa-map-marker-alt"></i> Alamat Lengkap</label>
                <textarea name="alamat" id="alamat" placeholder="Masukkan alamat lengkap" required><?= $_POST['alamat'] ?? '' ?></textarea>
                <?php if (isset($errors['alamat'])): ?>
                    <div class="error"><i class="fas fa-exclamation-circle"></i> <?= $errors['alamat'] ?></div>
                <?php endif; ?>
            </div>

            <div style="margin-top: 32px;">
                <button type="submit" class="btn">
                    <i class="fas fa-save"></i> Simpan Data
                </button>
                <a href="index.php?controller=pelanggan&action=index" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</body>
</html>
