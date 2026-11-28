# TopUp

Aplikasi web **top-up game** dengan dua peran: **pengguna** yang memesan top-up, dan **admin** yang mengelola game, paket harga, dan transaksi. Dibangun dengan PHP dan CodeIgniter 4 sebagai tugas perkuliahan, lalu diperkuat keamanannya.

## Fitur
**Pengguna**
- Daftar dan login (kata sandi disimpan sebagai hash bcrypt).
- Memilih game dan paket, mengisi ID akun game, memilih metode pembayaran (QRIS, DANA, OVO, Alfamart, Indomaret, transfer bank), lalu mengirim pesanan.

**Admin**
- Dashboard ringkasan (jumlah game, paket, transaksi) dan grafik transaksi per game.
- Kelola game (nama, gambar), paket harga, dan transaksi (tambah, ubah, hapus).

## Teknologi
PHP 8.1+ &middot; CodeIgniter 4 &middot; MySQL/MariaDB &middot; Bootstrap &middot; Chart.js

## Menjalankan di komputer sendiri
1. Pastikan PHP 8.1+ (ekstensi `intl`, `mbstring`, `mysqli`) dan MySQL/MariaDB terpasang (misalnya lewat Laragon atau XAMPP).
2. Buat database lalu impor skema dan data contoh:
   ```sql
   CREATE DATABASE db_uts_10122491 CHARACTER SET utf8mb4;
   ```
   ```bash
   mysql -u root db_uts_10122491 < Topup.sql
   ```
3. Salin berkas konfigurasi dan sesuaikan:
   ```bash
   cp env .env
   ```
   Isi `app.baseURL` dan bagian `database.default.*` di `.env`. Berkas `.env` tidak ikut tersimpan di Git.
4. Jalankan server pengembangan:
   ```bash
   php spark serve
   ```
   Buka `http://localhost:8080`.

### Akun demo
| Peran | Username | Kata sandi |
|---|---|---|
| Admin | `admin` | `Admin@Demo2026` |
| Pengguna | `user` | `User@Demo2026` |

Akun lain pada `Topup.sql` sengaja "dikunci" (tidak ada kata sandi yang diketahui). **Ganti kata sandi akun demo sebelum aplikasi dipasang di server publik.**

### Memperbarui database lama
Jika database sudah berjalan (dibuat dari versi lama `Topup.sql`), jalankan `database/perbaikan.sql` untuk menambah kolom yang dibutuhkan dan indeks unik. Kata sandi lama yang masih polos otomatis diubah menjadi hash saat pemiliknya berhasil login.

## Keamanan
Hasil audit dan perbaikan pada versi ini:
- **Kata sandi di-hash** (`password_hash`/`password_verify`), akun lama dimigrasi otomatis saat login.
- **Hak akses admin dijaga** di level route (`auth:admin`), sebelumnya pengguna biasa bisa membuka halaman admin.
- **Proteksi CSRF** aktif untuk semua form dan permintaan AJAX; aksi hapus hanya lewat `POST`.
- **Unggah gambar dibatasi** (JPG, PNG, WEBP, maks. 2 MB), diperiksa dari isi berkas, dan disimpan dengan nama acak.
- **Output di-escape** (`esc()`) untuk mencegah XSS.
- **Pembatasan percobaan login** (5 kali per menit per IP) dan **regenerasi ID sesi** setelah login.
- **Validasi pesanan di sisi server:** paket harus milik game yang dipilih, metode pembayaran dari daftar yang diizinkan, dan `user_id` selalu diambil dari sesi.
- Header keamanan (`SecureHeaders`) aktif.

Catatan: logout masih lewat tautan `GET` (dampak kecil), dan aplikasi ini belum terhubung ke payment gateway sungguhan.

## Struktur singkat
```
app/Controllers   UserController, AdminController, TransactionController, LoginController
app/Filters       AuthFilter (auth dan auth:admin)
app/Models        Game, Package, Transaction, User
app/Views         halaman pengguna dan admin
app/Config        Routes, Filters, dan konfigurasi CI4
database/         perbaikan.sql (migrasi untuk database lama)
Topup.sql         skema dan data contoh
```

## Lisensi
MIT, lihat berkas `LICENSE`.
