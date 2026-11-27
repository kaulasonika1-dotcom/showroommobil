# Showroom Mobilku — Website Manajemen Showroom

Website manajemen showroom mobil dengan tema **"Old Money"** (hijau tua, emas, krem, font serif klasik).
Dibangun dengan **PHP native + MySQL (mysqli)** — tanpa framework, mudah dijalankan di XAMPP/Laragon.

## Fitur

- **Halaman Katalog publik** (`katalog.php`) — tampilan mewah untuk calon pembeli, tanpa perlu login, bisa difilter per merek, otomatis menandai unit yang sudah terjual "Terjual"
- Login admin (terhubung ke tabel `tb_admin` & `tb_staff`)
- Dashboard ringkasan (jumlah mobil, transaksi, customer, staff, total omzet)
- **CRUD lengkap** (Tambah, Lihat, Edit, Hapus) untuk:
  - Kategori Mobil (termasuk upload foto)
  - Penjualan (dengan dropdown relasi ke mobil, customer, staff)
  - Customer
  - Staff
  - Akun Admin
- Validasi relasi: data yang masih dipakai di tabel lain tidak bisa dihapus begitu saja (mencegah error foreign key)

## Cara Instalasi (XAMPP / Laragon)

1. Salin folder `showroom` ini ke dalam folder `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan **Apache** dan **MySQL** dari Control Panel XAMPP/Laragon.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Klik tab **Import**, pilih file `database.sql` yang ada di folder ini, lalu klik **Go**.
   - File ini akan otomatis membuat database `showroomobilku_db` beserta seluruh tabel dan data contoh
     (sama seperti struktur yang ada di database Anda saat ini).
   - Jika database `showroomobilku_db` sudah ada, sesuaikan dulu (backup/drop) sebelum import agar tidak bentrok.
5. Buka `config.php`, sesuaikan jika koneksi database Anda berbeda (host/user/password).
6. Akses website melalui browser:
   - **Halaman katalog publik** (untuk calon pembeli, tanpa login): `http://localhost/showroom/katalog.php`
   - **Halaman login admin**: `http://localhost/showroom/login.php`
7. Login dengan salah satu akun contoh:
   - Username: `kaulasonika` — Password: `admin2`
   - Username: `qinara` — Password: `admin1`

## Struktur Folder

```
showroom/
├── config.php              # Koneksi database
├── database.sql            # Struktur & data awal database
├── katalog.php              # Halaman katalog publik (tanpa login)
├── index.php                # Dashboard
├── login.php / logout.php   # Autentikasi
├── includes/
│   ├── auth.php             # Cek sesi login
│   ├── header.php           # Bagian atas halaman (buka HTML + sidebar)
│   ├── sidebar.php          # Menu navigasi
│   └── footer.php           # Bagian bawah halaman (tutup HTML)
├── assets/
│   ├── css/style.css        # Tema "Old Money"
│   └── img/                 # Tempat foto mobil hasil upload
├── kategori_mobil/          # CRUD Kategori Mobil (+upload foto)
├── penjualan/                # CRUD Penjualan
├── customer/                 # CRUD Customer
├── staff/                    # CRUD Staff
└── admin/                    # CRUD Akun Admin
```

## Catatan Keamanan (Penting)

Untuk kesederhanaan, contoh ini mengikuti pola password **plain text** yang sudah ada di database Anda
(sesuai screenshot tabel `tb_admin`). Untuk aplikasi produksi/nyata, sangat disarankan:
- Gunakan `password_hash()` saat menyimpan password dan `password_verify()` saat login.
- Gunakan **prepared statements** (mysqli/PDO) alih-alih string SQL langsung, untuk mencegah SQL Injection.
- Batasi ukuran & validasi tipe file saat upload foto.

Kode ini sudah menggunakan `mysqli_real_escape_string` sebagai proteksi dasar, namun prepared statements
tetap jauh lebih aman untuk aplikasi yang akan online/publik.
