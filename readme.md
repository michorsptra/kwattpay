# KwattPay ⚡

Sistem Informasi Pembayaran Listrik Pascabayar berbasis web menggunakan CodeIgniter 3.

## 📌 Deskripsi Singkat

KwattPay adalah aplikasi berbasis web yang digunakan untuk:

- Mencatat penggunaan listrik pelanggan
- Menghitung dan menampilkan tagihan bulanan
- Melakukan proses pembayaran secara digital
- Mengelola data pelanggan, tarif, dan tagihan (oleh admin)

## 👥 Role Pengguna

### 1. Pelanggan

- Registrasi dan login
- Melengkapi data profil
- Menginput data penggunaan listrik setiap bulan
- Melihat tagihan listrik berdasarkan penggunaan
- Melakukan pembayaran tagihan
- Melihat riwayat pembayaran

### 2. Admin

- Login sebagai admin
- Melihat dan mengelola data pelanggan
- Menambah, mengedit, menghapus tarif listrik
- Melihat seluruh tagihan pelanggan

---

## 🧾 Struktur Tabel Utama (Database: `kwattpay`)

- `user`: Menyimpan data admin
- `pelanggan`: Menyimpan data user/pelanggan listrik
- `tarif`: Menyimpan daya listrik dan tarif per kWh
- `penggunaan`: Mencatat penggunaan meteran bulanan
- `tagihan`: Menyimpan rincian tagihan berdasarkan penggunaan
- `pembayaran`: Menyimpan data pembayaran pelanggan
- `level`: Menyimpan role pengguna (admin, petugas)

---

## 🧪 Fitur Validasi & Keamanan

- Autentikasi login pelanggan & admin
- Hash password menggunakan `password_hash`
- Session login terproteksi
- Validasi form (semua field wajib diisi)
- Meter akhir wajib lebih besar dari meter awal
- Cegah input penggunaan berulang di bulan yang sama

---

## 🔧 Cara Menjalankan Proyek

1. Clone atau copy file ke folder `htdocs/` (jika pakai XAMPP)
2. Import database dari file `kwattpay.sql` via phpMyAdmin
3. Konfigurasi file:
   - `application/config/config.php` → base URL
   - `application/config/database.php` → koneksi ke database
4. Jalankan aplikasi via browser: `http://localhost/kwattpay`

---

## 👨‍💻 Dibuat oleh

- Nama: Rafie Aliefa Khana Kotjek
- NIM: 15220363
