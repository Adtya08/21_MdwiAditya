# Website SMKN 1 Dlanggu - Informasi Kegiatan
### Dibuat oleh: MdwiAditya (No. Absen 21)

---

## CARA INSTALASI

### 1. Persiapan Server
Pastikan XAMPP / LARAGON / WAMP sudah berjalan dengan:
- Apache aktif
- MySQL aktif

### 2. Letakkan Folder Proyek
Copy folder `21_MdwiAditya` ke dalam:
- **XAMPP**: `C:/xampp/htdocs/`
- **LARAGON**: `C:/laragon/www/`

### 3. Import Database
1. Buka browser → akses `http://localhost/phpmyadmin`
2. Klik **"Import"**
3. Pilih file `21_MdwiAditya.sql` dari dalam folder ini
4. Klik **"Go"**

### 4. Konfigurasi Database (jika perlu)
Buka file `config.php` dan sesuaikan:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // username MySQL Anda
define('DB_PASS', '');           // password MySQL Anda
define('DB_NAME', '21_MdwiAditya');
```

### 5. Akses Website
Buka browser dan akses:
- **Front-end**: `http://localhost/21_MdwiAditya/`
- **Login Admin**: `http://localhost/21_MdwiAditya/login.php`

---

## KREDENSIAL ADMIN
| Field    | Value     |
|----------|-----------|
| Username | admin     |
| Password | Dlanggu   |

---

## STRUKTUR FILE
```
21_MdwiAditya/
├── config.php          → Konfigurasi database
├── index.php           → Halaman Home (daftar kegiatan)
├── hubungi.php         → Halaman Hubungi Kami
├── login.php           → Halaman Login Administrator
├── logout.php          → Proses logout
├── 21_MdwiAditya.sql   → File export database
├── uploads/            → Folder upload gambar kegiatan
└── admin/
    ├── auth_check.php  → Pengecekan session
    ├── index.php       → Dashboard admin (list kegiatan)
    ├── tambah.php      → Form tambah kegiatan
    └── edit.php        → Form edit kegiatan
```

---

## FITUR WEBSITE
### Front-end:
- ✅ Halaman Home dengan daftar kegiatan (dinamis dari database)
- ✅ Kegiatan terbaru tampil paling atas (ORDER BY tanggal DESC)
- ✅ Minimal 5 data kegiatan sudah tersedia
- ✅ Halaman Hubungi Kami (alamat, telepon, nama programmer)
- ✅ Halaman Login

### Back-end (Admin):
- ✅ Login dengan username: admin, password: Dlanggu
- ✅ Tambah data kegiatan (dengan upload gambar opsional)
- ✅ Edit/Update data kegiatan
- ✅ Hapus data kegiatan
- ✅ Tombol Logout → redirect ke halaman utama

### Teknologi:
- PHP (tanpa framework)
- MySQL
- Bootstrap 5.3
- Bootstrap Icons
