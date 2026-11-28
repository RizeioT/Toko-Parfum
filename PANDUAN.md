# Panduan pasang: Toko Parfum (Laravel 13)

Isi folder ini hanya file aplikasi (migration, model, controller, view, seeder, CSS). Folder `vendor/` dan kerangka Laravel kamu buat sendiri lewat Composer. Tidak perlu `npm install`, karena tampilan memakai satu file CSS biasa (`public/css/app.css`).

## 1. Pasang

Di terminal (PowerShell atau CMD):

```
composer create-project laravel/laravel toko-parfum
```

Ekstrak zip ini, lalu salin isinya ke dalam folder `toko-parfum`. Cara cepat di Windows (jalankan dari folder tempat zip diekstrak):

```
robocopy toko-parfum-overlay toko-parfum /E
```

Tiga file bawaan Laravel akan tertimpa, dan memang itu yang diinginkan: `app/Models/User.php`, `routes/web.php`, `database/seeders/DatabaseSeeder.php`.

## 2. Database dan jalankan

```
cd toko-parfum
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000

- Laravel 13 memakai SQLite secara bawaan. Kalau muncul pertanyaan membuat file `database.sqlite`, jawab yes.
- Kalau mau MySQL: ubah `DB_CONNECTION`, `DB_DATABASE`, dan seterusnya di `.env`, buat databasenya, lalu jalankan perintah `migrate:fresh --seed` lagi.
- Setelah mengubah `.env`, jalankan `php artisan config:clear`.

## 3. Akun contoh

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | admin@parfum.test | admin12345 |
| Pelanggan | user@parfum.test | user12345 |

Ganti kata sandi ini kalau project akan dipublikasikan di mana pun.

## 4. Gambar produk

Tanpa gambar, toko tetap jalan dan menampilkan ilustrasi botol sesuai warna aroma. Untuk memasang gambar asli, ada dua cara:

1. **Lewat admin**: menu Produk, Ubah, pilih file gambar (jpg, png, webp, maks 2 MB).
2. **Lewat folder**: taruh file di `storage/app/public/products/` dengan nama persis seperti di bawah (setelah `php artisan storage:link`).

```
dior-sauvage-edt-100ml.jpg
chanel-bleu-de-chanel-edp-100ml.jpg
yves-saint-laurent-libre-edp-50ml.jpg
chanel-coco-mademoiselle-edp-50ml.jpg
maison-francis-kurkdjian-baccarat-rouge-540-edp-70ml.jpg
creed-aventus-100ml.jpg
tom-ford-black-orchid-edp-50ml.jpg
giorgio-armani-acqua-di-gio-homme-edt-100ml.jpg
versace-eros-edt-100ml.jpg
lancome-la-vie-est-belle-edp-50ml.jpg
paco-rabanne-1-million-edt-100ml.jpg
marc-jacobs-daisy-edt-50ml.jpg
maison-margiela-replica-by-the-fireplace-edt-100ml.jpg
calvin-klein-ck-one-edt-100ml.jpg
hermes-terre-dhermes-edt-100ml.jpg
```

Untuk tugas kuliah, pakai gambar produk yang boleh dipakai (foto sendiri atau sumber yang mencantumkan lisensi) dan cantumkan sumbernya di laporan.

## 5. Fitur

- Pelanggan: daftar dan masuk, katalog dengan pencarian, filter aroma, gender, rentang harga, dan urutan; detail produk dengan piramida notes; keranjang (session); checkout; riwayat pesanan; batalkan pesanan saat masih menunggu pembayaran.
- Admin: ringkasan toko, CRUD produk (dengan upload gambar), CRUD kategori, kelola status pesanan.
- Stok dikurangi saat checkout (dengan penguncian baris di dalam transaksi) dan dikembalikan saat pesanan dibatalkan.
- Satu ukuran = satu produk, jadi tidak ada tabel varian.

## 6. Alur uji cepat

1. Masuk sebagai pelanggan, tambah dua parfum ke keranjang, ubah jumlah, checkout.
2. Cek "Pesanan saya": status "Menunggu pembayaran", dan stok produk berkurang.
3. Masuk sebagai admin, buka Pesanan, ubah status ke "Diproses", lalu ke "Dikirim".
4. Buat pesanan lain lalu batalkan, dan pastikan stoknya kembali.
5. Coba buka http://127.0.0.1:8000/admin sebagai pelanggan: harus muncul 403.

## 7. Yang perlu kamu cek sendiri

- **Kode ini belum pernah dijalankan di Laravel sungguhan.** Saya hanya memeriksa sintaks PHP dan keseimbangan tag Blade. Kalau ada error, salin pesan lengkapnya ke chat.
- **Notes parfum** ditulis ringkas dari pengetahuan umum. Cek ulang ke sumber resmi (situs merek atau Fragrantica) sebelum dikumpulkan.
- **Harga dan stok** adalah angka contoh, bukan harga pasar.
- Versi Laravel yang diminta dosen: kalau bukan 13, kabari dulu.

## 8. Menjalankan test otomatis

```
php artisan test
```

Test memakai database SQLite di memori, jadi database aslimu tidak tersentuh. Butuh ekstensi `pdo_sqlite` (sama seperti langkah awal). Cakupannya: login dan pembatasan percobaan, katalog dan filter, keranjang, checkout (termasuk stok dan pembatalan), akses admin, CRUD admin, dan seeder.

## 9. Menyimpan gambar produk supaya tidak hilang

Gambar yang diunggah lewat admin hanya ada di `storage/app/public/products`. Folder itu tidak ikut ke GitHub, dan database yang diisi ulang (`migrate:fresh --seed`) melupakan nama filenya. Dua perintah berikut mengatasinya:

```
php artisan products:prune-images
php artisan products:prune-images --delete
php artisan products:export-images
```

- `products:prune-images` menampilkan file di `storage` yang tidak dipakai produk mana pun, dan produk yang file gambarnya belum ada. Tanpa `--delete` tidak ada yang dihapus. Cadangkan folder `products` dulu sebelum memakai `--delete`.
- `products:export-images` menyalin gambar produk yang sedang terpasang ke `database/seeders/images`, diberi nama sesuai slug produk (misalnya `dior-sauvage-edt-100ml.webp`). Folder itu ikut di-commit ke GitHub.
- Saat `php artisan migrate:fresh --seed` dijalankan, seeder menyalin gambar dari `database/seeders/images` kembali ke `storage` dan menautkannya ke produk yang sesuai. Jadi gambar pulih sendiri, di komputer mana pun.

Kalau repositori dibuat publik, pastikan semua gambar di folder itu boleh disebarkan (foto sendiri atau berlisensi terbuka).
