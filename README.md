# Sistem Manajemen Bengkel & Service Kendaraan

Aplikasi berbasis PHP OOP untuk mengelola data bengkel kendaraan, meliputi pelanggan, kendaraan, mekanik, layanan service, dan pembayaran.

## 📋 Fitur Utama

- ✅ **CRUD Data Kendaraan** (Mobil & Motor)
- ✅ Manajemen Data Pelanggan
- ✅ Order Service & Detail Layanan
- ✅ Sistem Pembayaran
- ✅ Laporan Pendapatan
- ✅ **Implementasi OOP**: Inheritance, Interface, Abstract Class, Custom Exception
- ✅ **Database**: PDO & Prepared Statement

## 📁 Struktur Folder

```
bengkel-management/
├── config/
│   └── Database.php
├── controllers/
│   └── KendaraanController.php
├── models/
│   ├── User.php (abstract)
│   ├── Admin.php
│   ├── Kasir.php
│   ├── Pelanggan.php
│   ├── Kendaraan.php (abstract)
│   ├── Mobil.php
│   ├── Motor.php
│   ├── Mekanik.php
│   ├── LayananService.php
│   ├── OrderService.php
│   ├── DetailOrderService.php
│   ├── Sparepart.php
│   └── Pembayaran.php
├── views/
│   ├── home.php
│   └── kendaraan/
│       ├── index.php
│       ├── create.php
│       └── edit.php
├── interfaces/
│   ├── IRepository.php
│   └── IPrintable.php
├── exceptions/
│   ├── DataNotFoundException.php
│   └── ValidationException.php
├── helpers/
│   ├── Validator.php
│   └── Laporan.php
├── index.php
├── bengkel_db.sql
└── README.md
```

## 🎯 Konsep OOP yang Diterapkan

### 1. Inheritance (Pewarisan)
- `User` (abstract) → `Admin`, `Kasir`
- `Kendaraan` (abstract) → `Mobil`, `Motor`

### 2. Interface
- `IRepository` - untuk operasi CRUD (findById, findAll, save, delete)
- `IPrintable` - untuk fungsi print/cetak laporan

### 3. Abstract Class
- `User` dengan abstract method `hasAccess()`
- `Kendaraan` dengan abstract method `hitungTarifDasar()`

### 4. Custom Exception
- `DataNotFoundException` - ketika data tidak ditemukan di database
- `ValidationException` - ketika validasi input gagal

### 5. Encapsulation
- Properties private/protected dengan getter/setter

### 6. Polymorphism
- Method `hitungTarifDasar()` berbeda implementasi untuk Mobil (Rp 150.000) dan Motor (Rp 75.000)
- Method `hasAccess()` berbeda untuk Admin (full access) dan Kasir (limited access)

## 🚀 Instalasi

### 1. Clone atau Download Project
```bash
git clone [repository-url]
# atau extract file ZIP
```

### 2. Import Database
- Buka phpMyAdmin
- Import file `bengkel_db.sql`
- Database `bengkel_db` akan otomatis dibuat dengan sample data

### 3. Konfigurasi Database
Edit file `config/Database.php` sesuai konfigurasi MySQL Anda:

```php
private $host = 'localhost';
private $dbName = 'bengkel_db';
private $username = 'root';
private $password = '';
```

### 4. Jalankan Aplikasi
- Pastikan XAMPP/WAMP/Laragon sudah running
- Akses melalui browser: `http://localhost/bengkel-management/`

## 📸 Screenshot

### Dashboard
Halaman utama dengan menu navigasi ke berbagai fitur aplikasi

### Fitur CRUD Kendaraan (LENGKAP)
- **List**: Tampilkan semua data kendaraan dengan informasi pelanggan
- **Create**: Form tambah kendaraan baru dengan validasi
- **Edit**: Form edit kendaraan existing
- **Delete**: Hapus kendaraan dengan konfirmasi

## 🛠️ Teknologi

- PHP 7.4+ atau 8.x
- MySQL 5.7+ atau MariaDB
- PDO (PHP Data Objects)
- OOP (Object-Oriented Programming)

## 📊 Database Schema

**8 Tabel:**
1. `pelanggan` - Data pelanggan bengkel
2. `kendaraan` - Data kendaraan (mobil/motor)
3. `mekanik` - Data mekanik
4. `layanan_service` - Master layanan service
5. `sparepart` - Master sparepart
6. `order_service` - Transaksi order service
7. `detail_order_service` - Detail order (layanan + sparepart)
8. `pembayaran` - Data pembayaran

## 📝 Cara Penggunaan

### Menambah Kendaraan Baru
1. Klik menu "Data Kendaraan"
2. Klik tombol "+ Tambah Kendaraan"
3. Isi form:
   - Pilih Pelanggan
   - Nomor Polisi (contoh: B 1234 ABC)
   - Jenis: Mobil atau Motor
   - Merk (contoh: Toyota, Honda)
   - Model (contoh: Avanza, Vario)
   - Tahun (contoh: 2020)
4. Klik "Simpan"

### Mengedit Kendaraan
1. Pada list kendaraan, klik tombol "Edit"
2. Ubah data yang diperlukan
3. Klik "Update"

### Menghapus Kendaraan
1. Pada list kendaraan, klik tombol "Hapus"
2. Konfirmasi penghapusan
3. Data kendaraan akan dihapus

## 🎓 Catatan Tugas

Proyek ini memenuhi semua requirement tugas:

✅ Minimal 10 class (18 class dibuat)
✅ Atribut dan method tiap class
✅ Relasi antar class (Association, Inheritance, Dependency, Composition)
✅ Minimal 2 contoh inheritance (User, Kendaraan)
✅ Minimal 2 interface (IRepository, IPrintable)
✅ Minimal 2 abstract class (User, Kendaraan)
✅ Minimal 2 custom exception (DataNotFoundException, ValidationException)
✅ CRUD lengkap untuk Kendaraan
✅ PDO + prepared statement
✅ Struktur folder rapi (MVC pattern)

## 👨‍💻 Author

Tugas Proyek PHP OOP - Sistem Manajemen Bengkel & Service Kendaraan

## 📄 Lisensi

Project ini dibuat untuk keperluan pembelajaran dan tugas kuliah.
