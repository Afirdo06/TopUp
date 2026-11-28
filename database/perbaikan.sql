-- Migrasi untuk database TopUp yang SUDAH berjalan (instalasi baru cukup impor Topup.sql).
-- Cadangkan database sebelum menjalankan skrip ini.
-- Skrip ini aman dijalankan pada MySQL/MariaDB; jalankan per bagian dan baca pesan galatnya.

-- 1) Kolom yang dipakai kode pendaftaran dan model (lewati baris yang kolomnya sudah ada)
ALTER TABLE `users`
  ADD COLUMN `name` VARCHAR(255) NULL AFTER `id`,
  ADD COLUMN `email` VARCHAR(255) NULL AFTER `name`,
  ADD COLUMN `updated_at` TIMESTAMP NULL DEFAULT NULL;

-- 2) Cek duplikat sebelum membuat indeks unik. Kedua kueri harus mengembalikan 0 baris.
--    Jika ada hasil, ubah/hapus akun duplikat terlebih dahulu.
SELECT `username`, COUNT(*) AS jumlah FROM `users` GROUP BY `username` HAVING jumlah > 1;
SELECT `email`,    COUNT(*) AS jumlah FROM `users` WHERE `email` IS NOT NULL GROUP BY `email` HAVING jumlah > 1;

-- 3) Username dan email harus unik (email boleh NULL untuk akun lama)
ALTER TABLE `users`
  ADD UNIQUE KEY `uniq_users_username` (`username`),
  ADD UNIQUE KEY `uniq_users_email` (`email`);

-- 4) Kata sandi lama yang masih polos TIDAK perlu diubah manual:
--    aplikasi otomatis mengubahnya menjadi hash bcrypt pada saat akun tersebut berhasil login.
--    Untuk memaksa semua kata sandi polos diganti, minta pengguna melakukan "reset" atau
--    buat ulang akun admin dengan: UPDATE users SET password = '<hash dari password_hash()>' WHERE id = <id>;
