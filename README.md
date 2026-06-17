# Inventory Manager 📦

**Inventory Manager** adalah platform digital berbasis web yang dirancang khusus untuk memodernisasi tata kelola sarana dan prasarana di lingkungan pendidikan. Sistem ini mempermudah proses pencatatan aset sekolah, melacak status barang, dan mendigitalisasi alur peminjaman secara real-time.

---

## 🤵 Dikembangkan Oleh
* **Nama:** Valentino Athalla Akbar
* **Kelas:** XI-RPL

---

## ✨ Fitur Utama Sistem
Sesuai dengan blueprint sistem, proyek ini dilengkapi dengan 4 pilar fitur utama:
* **Manajemen Katalog & Stok Real-Time:** Memantau jumlah total aset, ketersediaan unit, dan update log sirkulasi barang masuk.
* **Dashboard Verifikasi Petugas:** Halaman khusus admin/petugas untuk memantau ringkasan data, grafik peminjaman aktif, hingga indikator keterlambatan.
* **Pengajuan Mandiri Berbasis Web:** Memungkinkan siswa atau staf mengajukan formulir peminjaman barang secara digital tanpa kertas (paperless).
* **Log & Riwayat Transaksi Komprehensif:** Rekam jejak digital yang mencatat siapa peminjam, barang yang diambil, waktu tenggat, hingga status pengembalian.

---

## 🛠️ Teknologi yang Digunakan
* **Backend Framework:** Laravel (PHP)
* **Frontend Framework:** Bootstrap 5.3 & Bootstrap Icons
* **Database:** MySQL / MariaDB
* **Font & Styling:** Inter Google Fonts

---

## 🚀 Panduan Instalasi Lokal (Local Deployment)

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal Anda:

### 1. Clone Repositori
```bash
git clone [https://github.com/vln33211/inventory-manager.git](https://github.com/vln33211/inventory-manager.git)
cd inventory-manager
```

### 2. Instalasi Dependensi Backend

Pastikan Anda sudah menginstal Composer, lalu jalankan perintah:
```bash
composer install
```

### 3. Konfigurasi Lingkungan (.env)

Salin file konfigurasi contoh dan buat file .env baru:
```bash
cp .env.example .env
```

Buka file .env yang baru dibuat, lalu sesuaikan pengaturan database Anda:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_kamu
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Migrasi Database & Seeding

Jalankan migrasi untuk membuat tabel-tabel sistem peminjaman ke database Anda:
```bash
php artisan migrate
```
(Opsional) Jika memiliki data tiruan/seeders:
```bash
php artisan db:seed
```

### 6. Jalankan Server Lokal
```bash
php artisan serve
```
Buka browser Anda dan akses sistem melalui alamat: http://127.0.0.1:8000

### 📝 Catatan Tambahan (Pengembangan Front-End)

Proyek ini telah melalui proses refactoring menyeluruh, memindahkan kerangka kerja utilitas tampilan visual lama ke Bootstrap 5.3 guna menghasilkan layout sidebar yang kokoh, topbar yang responsif, dan performa pemuatan halaman yang lebih ringan.
