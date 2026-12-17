# Resepin — Aplikasi Resep Kue + AI Agent (PHP + MySQL)

## Cara menjalankan (XAMPP / phpMyAdmin)
1. Salin folder `resepin` ke `C:\xampp\htdocs\`
2. Jalankan Apache dan MySQL di XAMPP.
3. Buka http://localhost/phpmyadmin → tab **Import** → pilih `database/resepin.sql` → **Go**.
   (File ini otomatis membuat database `resepin`.)
4. Cek `config.php` (default: user `root`, password kosong).
5. Buka http://localhost/resepin/
6. Login demo: `rian@email.com` / `rian123`

## Struktur
- `index.php` Beranda | `resep.php` daftar + detail | `ai-agent.php` chat AI | `favorit.php` | `dashboard.php`
- `api/ai.php` mesin AI Agent (rekomendasi hanya dari tabel `resep`)
- `database/resepin.sql` struktur tabel + dataset 7 kue + sumber rujukan

## Foto kue
Taruh foto di `assets/img/` dengan nama sesuai slug, mis. `cheesecake-oreo.jpg`, `black-forest-cake.jpg`,
`red-velvet-cake.jpg`, `rainbow-cake.jpg`, `japanese-cotton-cake.jpg`, `brownies-cokelat.jpg`, `tiramisu-cake.jpg`.
Jika belum ada, aplikasi menampilkan placeholder emoji.

## Dataset
Setiap resep punya rujukan di tabel `sumber_data` (ditampilkan di halaman Tentang dan di tiap resep).
Ekstensi PHP yang dibutuhkan: pdo_mysql dan mbstring (aktif default di XAMPP).
