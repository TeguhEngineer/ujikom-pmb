# Sistem Informasi Penerimaan Mahasiswa Baru (PMB)

Aplikasi web untuk mengelola proses penerimaan mahasiswa baru secara digital, dibangun dengan Laravel 11 dan TailwindCSS.

## 📋 Deskripsi

Sistem PMB adalah aplikasi berbasis web yang memfasilitasi proses pendaftaran mahasiswa baru secara online. Sistem ini memungkinkan calon mahasiswa untuk mendaftar, melakukan pembayaran, dan memantau status pendaftaran mereka. Administrator dapat mengelola data pendaftaran, verifikasi pembayaran, dan menghasilkan laporan.

## ✨ Fitur Utama

### Untuk Calon Mahasiswa
- ✅ Pendaftaran online dengan formulir lengkap
- ✅ Upload bukti pembayaran (JPG, PNG, PDF)
- ✅ Tracking status pendaftaran real-time
- ✅ Dashboard informasi pendaftaran
- ✅ Manajemen profil pengguna

### Untuk Administrator
- ✅ Dashboard statistik dan aktivitas terbaru
- ✅ Manajemen master data (Fakultas & Program Studi)
- ✅ Verifikasi pendaftaran calon mahasiswa
- ✅ Konfirmasi pembayaran dengan preview bukti
- ✅ Laporan pendaftaran dengan filter lengkap
- ✅ Laporan pembayaran dan pendapatan
- ✅ Export laporan ke PDF (print-friendly)
- ✅ Manajemen user dan role

### Fitur Teknis
- ✅ Authentication dengan Laravel Breeze
- ✅ Role-based access control (Administrator & User)
- ✅ Stored procedures untuk query kompleks
- ✅ Auto-generate kode pendaftaran & pembayaran
- ✅ File upload dengan validasi
- ✅ Responsive design dengan TailwindCSS
- ✅ Modal-based forms
- ✅ Toast notifications

## 🛠️ Teknologi

- **Framework:** Laravel 11
- **Frontend:** TailwindCSS, Alpine.js
- **Database:** MySQL 8.0 / MariaDB 10.3+
- **PHP:** 8.2+
- **Node.js:** 16.x+

## 📦 Instalasi

### Persyaratan Sistem
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL 8.0 atau MariaDB 10.3+

### Langkah Instalasi

1. **Clone repository**
```bash
git clone <repository-url>
cd pmb
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Setup environment**
```bash
copy .env.example .env
php artisan key:generate
```

4. **Konfigurasi database di `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pmb_database
DB_USERNAME=root
DB_PASSWORD=
```

5. **Buat database**
```bash
mysql -u root -p
CREATE DATABASE pmb_database;
exit;
```

6. **Run migrations**
```bash
php artisan migrate
```

7. **Import stored procedures**
```bash
mysql -u root -p pmb_database < database/stored_procedures.sql
```

8. **Seed data (opsional)**
```bash
php artisan db:seed
```

9. **Create storage link**
```bash
php artisan storage:link
```

10. **Build assets**
```bash
npm run build
```

11. **Start development server**
```bash
php artisan serve
```

Aplikasi dapat diakses di: `http://localhost:8000`

## 👤 Default Users

Setelah seeding, gunakan kredensial berikut:

**Administrator:**
- Email: admin@gmail.com
- Password: password

**Calon Mahasiswa (Sample):**
- Email: budi@gmail.com
- Password: password

## 📊 Struktur Database

### Tabel Utama

**users**
- Menyimpan data pengguna (admin & calon mahasiswa)
- Role: administrator, user

**fakultas**
- Master data fakultas
- Relasi: hasMany program_studis

**program_studis**
- Master data program studi
- Field: kode, nama, biaya_pendaftaran, kuota_mahasiswa
- Relasi: belongsTo fakultas

**calon_mahasiswas**
- Data pendaftaran calon mahasiswa
- Status: menunggu_verifikasi, diterima, ditolak
- Relasi: belongsTo user, program_studi

**pembayarans**
- Data pembayaran pendaftaran
- Status: pending, lunas, gagal
- Relasi: belongsTo calon_mahasiswa, program_studi

### Stored Procedures

1. `sp_laporan_pendaftaran` - Laporan pendaftaran dengan filter
2. `sp_statistik_pendaftaran` - Statistik pendaftaran
3. `sp_laporan_pembayaran` - Laporan pembayaran dengan filter
4. `sp_statistik_pembayaran` - Statistik pembayaran & pendapatan
5. `sp_laporan_pendaftaran_per_prodi` - Laporan per program studi
6. `sp_laporan_pembayaran_per_prodi` - Laporan pembayaran per prodi
7. `sp_dashboard_statistics` - Statistik dashboard admin

## 🗂️ Struktur Project

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/                    # Authentication controllers
│   │   ├── CalonMahasiswaController.php
│   │   ├── FakultasController.php
│   │   ├── ProgramStudiController.php
│   │   ├── PembayaranController.php
│   │   ├── PembayaranAdminController.php
│   │   ├── LaporanController.php
│   │   ├── UserManajemenController.php
│   │   └── RegisterCalonMahasiswaController.php
│   ├── Middleware/
│   │   ├── AdminMiddleware.php
│   │   └── OperatorMiddleware.php
│   └── Requests/
│       └── ProfileUpdateRequest.php
├── Models/
│   ├── User.php
│   ├── Fakultas.php
│   ├── ProgramStudi.php
│   ├── CalonMahasiswa.php
│   └── Pembayaran.php
└── Traits/
    └── HasActivityLog.php

database/
├── migrations/
│   ├── create_fakultas_table.php
│   ├── create_program_studis_table.php
│   ├── create_calon_mahasiswas_table.php
│   └── create_pembayarans_table.php
├── seeders/
│   └── DatabaseSeeder.php
└── stored_procedures.sql

resources/
├── views/
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register-mahasiswa.blade.php
│   ├── dashboard.blade.php
│   ├── fakultas/
│   ├── program_studi/
│   ├── pendaftaran/
│   ├── pembayaran/
│   ├── admin/
│   │   ├── pembayaran/
│   │   └── laporan/
│   └── layouts/
└── ...

routes/
├── web.php
└── auth.php
```

## 🔐 Middleware & Authorization

### Admin Middleware
Hanya user dengan role `administrator` yang dapat mengakses.

```php
Route::middleware('admin')->group(function () {
    Route::resource('fakultas', FakultasController::class);
    Route::resource('prodi', ProgramStudiController::class);
    // ...
});
```

### Operator Middleware
User dengan role `administrator` atau `operator` dapat mengakses.

```php
Route::middleware('operator')->group(function () {
    Route::get('/pendaftaran', [CalonMahasiswaController::class, 'index']);
    // ...
});
```

## 📝 Format Kode Otomatis

- **Kode Pendaftaran:** PMB + Tahun + 4 digit (contoh: PMB20260001)
- **Kode Pembayaran:** PAY + Tahun + 4 digit (contoh: PAY20260001)

## 🎨 Fitur UI/UX

- Responsive design untuk desktop & mobile
- Gradient background dengan tema biru
- Modal-based forms untuk CRUD operations
- Toast notifications untuk feedback
- Loading states & error handling
- Print-friendly report pages
- Icon graduation cap sebagai logo

## 📄 Dokumentasi Lengkap

Untuk dokumentasi lengkap, lihat:
- **MANUAL-BOOK.md** - Panduan pengguna lengkap
- **PENGEMBANGAN.md** - Rencana pengembangan sistem

## 🚀 Development

### Build untuk production
```bash
npm run build
```

### Clear cache
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
```

### Run migrations fresh
```bash
php artisan migrate:fresh --seed
```

## 🔧 Troubleshooting

### Error: Illegal mix of collations
Pastikan database menggunakan collation `utf8mb4_unicode_ci`:
```sql
ALTER DATABASE pmb_database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Storage link tidak berfungsi
```bash
php artisan storage:link
```

### Permission error pada storage
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

## 📞 Support

Untuk bantuan lebih lanjut:
- Email: support@pmb.ac.id
- Dokumentasi: Lihat MANUAL-BOOK.md

## 📜 License

MIT License

---

**© 2026 Sistem Informasi PMB. All Rights Reserved.**
