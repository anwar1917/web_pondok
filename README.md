# SIA Pondok Pesantren Nahdhatul Arifin (PHP + MySQL)

Kebutuhan: PHP 7.4 atau lebih baru (ekstensi PDO MySQL), MySQL/MariaDB.

## Pemasangan
1. Salin folder ini ke server (htdocs XAMPP, atau public_html hosting).
2. Impor `database.sql` lewat phpMyAdmin (atau: mysql -u root -p < database.sql).
3. Sesuaikan DB_HOST, DB_NAME, DB_USER, DB_PASS di `config.php`.
4. Buka `login.php`. Akun awal: admin / admin123, lalu segera ganti lewat menu Ganti Password.

## Catatan
- Biaya tahunan dihitung per Tahun Pelajaran (TP), biaya bulanan per bulan.
- Data santri dan pembayaran dari website demo tidak otomatis pindah ke database ini.
- Untuk dipakai di internet: gunakan HTTPS, ganti password admin, dan jangan memakai user root MySQL.
