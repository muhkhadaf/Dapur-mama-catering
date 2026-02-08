# Sistem Pemesanan Catering Gizi Medis (CSP)

Sistem ini adalah aplikasi web untuk pemesanan catering yang menggunakan algoritma **Constraint Satisfaction Problem (CSP)** untuk merekomendasikan menu harian berdasarkan kebutuhan gizi dan kondisi medis pengguna (Diabetes, Hipertensi, dll).

## Fitur Utama
- **CSP Engine**: Algoritma cerdas untuk memilih kombinasi menu Sarapan, Makan Siang, dan Makan Malam yang sesuai dengan BMR dan batasan medis.
- **Profil Kesehatan**: Input data tinggi, berat, aktivitas, dan kondisi medis untuk perhitungan akurat.
- **Rekomendasi Otomatis**: Menghindari alergen dan membatasi gula/garam sesuai kondisi.
- **Tailwind CSS**: Desain modern dan responsif.

## Persyaratan Sistem
- PHP 8.0 atau lebih baru
- MySQL Database
- Web Server (Apache/Nginx) - XAMPP direkomendasikan untuk Windows

## Cara Instalasi
1. **Database**:
   - Buat database baru bernama `catering_csp` di phpMyAdmin.
   - Import file `database.sql` (tersedia di folder artifacts atau root user jika dicopy).
   - Pastikan user `root` tanpa password (default XAMPP), atau sesuaikan di `config/database.php`.

2. **Jalankan Aplikasi**:
   - Pindahkan folder project ke `htdocs`.
   - Buka browser dan akses `http://localhost/catering`.

3. **Akun Demo**:
   - **Admin**: `admin@catering.com` / `password`
   - **Pelanggan**: `budi@gmail.com` / `password` (User dengan Diabetes)

## Struktur Folder
- `/config` - Koneksi database
- `/controllers` - Logika aplikasi
- `/models` - Interaksi database
- `/views` - Tampilan (HTML/PHP)
- `/helpers` - Logika CSP (`CSPEngine.php`)

## Algoritma CSP
Logika CSP terdapat di `helpers/CSPEngine.php`.
1. **Filter Domain**: Menghapus menu yang mengandung alergen user atau melebihi batas gula/garam medis.
2. **Kombinasi**: Mencari kombinasi (Sarapan, Siang, Malam) yang total kalorinya mendekati TDEE (Total Daily Energy Expenditure) pengguna.
3. **Seleksi**: Memilih kombinasi dengan deviasi kalori terkecil.
