<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kendaraan - Bengkel Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        input:focus, select:focus { outline: none; border-color: #007bff; }
        .btn { padding: 12px 24px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn:hover { background: #0056b3; }
        .btn-secondary { background: #6c757d; margin-left: 10px; text-decoration: none; display: inline-block; }
        .btn-secondary:hover { background: #5a6268; }
        .error { color: #dc3545; font-size: 14px; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tambah Kendaraan Baru</h1>

        <form method="POST" action="index.php?controller=kendaraan&action=store">
            <div class="form-group">
                <label for="pelanggan_id">Pelanggan</label>
                <select name="pelanggan_id" id="pelanggan_id" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php foreach ($dataPelanggan as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= (isset($_POST['pelanggan_id']) && $_POST['pelanggan_id'] == $p['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['pelanggan_id'])): ?>
                    <div class="error"><?= $errors['pelanggan_id'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="nomor_polisi">Nomor Polisi</label>
                <input type="text" name="nomor_polisi" id="nomor_polisi" value="<?= $_POST['nomor_polisi'] ?? '' ?>" placeholder="B 1234 XYZ" required>
                <?php if (isset($errors['nomor_polisi'])): ?>
                    <div class="error"><?= $errors['nomor_polisi'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="jenis">Jenis Kendaraan</label>
                <select name="jenis" id="jenis" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="mobil" <?= (isset($_POST['jenis']) && $_POST['jenis'] == 'mobil') ? 'selected' : '' ?>>Mobil</option>
                    <option value="motor" <?= (isset($_POST['jenis']) && $_POST['jenis'] == 'motor') ? 'selected' : '' ?>>Motor</option>
                </select>
                <?php if (isset($errors['jenis'])): ?>
                    <div class="error"><?= $errors['jenis'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="merk">Merk</label>
                <input type="text" name="merk" id="merk" value="<?= $_POST['merk'] ?? '' ?>" placeholder="Toyota, Honda, Yamaha, dll" required>
                <?php if (isset($errors['merk'])): ?>
                    <div class="error"><?= $errors['merk'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="model">Model</label>
                <input type="text" name="model" id="model" value="<?= $_POST['model'] ?? '' ?>" placeholder="Avanza, Vario, dll" required>
                <?php if (isset($errors['model'])): ?>
                    <div class="error"><?= $errors['model'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="tahun">Tahun</label>
                <input type="number" name="tahun" id="tahun" value="<?= $_POST['tahun'] ?? '' ?>" placeholder="2020" min="1900" max="<?= date('Y') ?>" required>
                <?php if (isset($errors['tahun'])): ?>
                    <div class="error"><?= $errors['tahun'] ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn">Simpan</button>
            <a href="index.php?controller=kendaraan&action=index" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>
