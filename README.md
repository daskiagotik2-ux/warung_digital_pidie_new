# Warung Digital Pidie

Marketplace untuk mempertemukan pembeli dengan UMKM lokal Kabupaten Pidie.

## Dokumen proyek

- [Analisis kebutuhan dan SRS](./Analisis_Kebutuhan.md)
- [Desain UI/UX, wireframe, mockup, dan prototype](./Desain_UI_UX.md)
- [Diagram sistem](./DOKUMENTASI_DIAGRAM.md)
- [Source code, database SQL, dan repository](./PENGEMBANGAN_APLIKASI.md)
- [Laporan Pengujian Sistem dan Black Box](./Pengujian_Sistem.md)
- [Laporan Aplikasi Final, akun demo, dan video demonstrasi](./Aplikasi_Final.md)
- [Laporan Akhir lengkap (Markdown)](./Laporan_Akhir.md)
- [Laporan Akhir lengkap (PDF)](./Laporan_Akhir.pdf)

## Menjalankan secara lokal

Prasyarat: PHP 8.1+, Composer, Node.js, dan MySQL (atau SQLite untuk pengembangan cepat).

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Untuk MySQL/XAMPP, buat database `warung_digital_pidie` lalu ubah koneksi di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=warung_digital_pidie
DB_USERNAME=root
DB_PASSWORD=
```

Migrasikan dan isi katalog contoh, kemudian jalankan aplikasi:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Gambar katalog contoh memakai URL gambar eksternal; unggahan lokal disimpan di `storage/app/public`.
Isi `WDP_CONTACT_EMAIL`, `WDP_CONTACT_WHATSAPP`, `WDP_INSTAGRAM_URL`, dan `WDP_FACEBOOK_URL` di `.env` untuk mengaktifkan tautan kontak dan media sosial pada footer.

### Foto unggahan saat hosting

Penyimpanan lokal `public` cocok untuk pengembangan, tetapi tidak menjamin foto tetap tersedia pada hosting yang instance-nya dapat berganti. Foto produk, profil, logo/banner toko, dan bukti pengiriman memakai satu disk unggahan. Untuk Wasmer atau hosting sejenis, siapkan bucket S3-compatible persisten, lalu atur environment berikut:

```dotenv
UPLOAD_DISK=s3
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=...
AWS_BUCKET=...
AWS_URL=https://alamat-publik-bucket-atau-cdn
AWS_ENDPOINT=https://endpoint-s3
AWS_USE_PATH_STYLE_ENDPOINT=false
AWS_DEFAULT_VISIBILITY=public
```

`AWS_ENDPOINT` hanya diperlukan untuk layanan S3-compatible yang membutuhkannya. Atur akses baca publik hanya untuk folder `products/`, `stores/`, dan `profile-photos/`; jangan buka folder `shipping-proofs/`. Bukti pengiriman disimpan privat dan disajikan melalui route aplikasi yang memeriksa hak akses. Simpan kredensial sebagai secret hosting, jangan masukkan ke Git. `PRODUCT_IMAGE_DISK` lama tetap didukung sebagai fallback jika `UPLOAD_DISK` belum diatur.

Sebelum beralih dari lokal, salin unggahan lama ke bucket dengan mempertahankan struktur folder agar path di database tetap cocok:

```bash
aws s3 sync storage/app/public s3://NAMA_BUCKET
aws s3 sync storage/app/shipping-proofs s3://NAMA_BUCKET/shipping-proofs
```

Untuk layanan S3-compatible, tambahkan `--endpoint-url https://ENDPOINT`. Pastikan penyalinan selesai sebelum deploy dengan `UPLOAD_DISK=s3`; file lokal tidak dipindahkan otomatis.

### Deploy ke Wasmer

Repositori menyediakan `wasmer.toml` untuk PHP 8.3.4 dan `app.yaml.example` untuk Edge. Sebelum deploy:

1. Salin `app.yaml.example` menjadi `app.yaml`, lalu ganti `owner` dengan namespace Wasmer akun Anda.
2. Atur `UPLOAD_DISK=s3` dan buat app/secret di Wasmer untuk `APP_KEY`, `APP_URL`, serta kredensial object storage (`AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_URL`, dan jika perlu `AWS_ENDPOINT`). Jangan simpan nilainya di repositori.
3. Gunakan ZIP Wasmer yang telah dibangun, atau jalankan `composer install --no-dev --optimize-autoloader` dan `npm ci && npm run build` sebelum deploy dari source.
4. Setelah database MySQL Wasmer tersedia, jalankan migrasi Laravel sekali dengan `php artisan migrate --force`. Konfigurasi aplikasi menerima `DB_NAME` yang disediakan Wasmer.

Database terkelola Wasmer pada konfigurasi contoh berada di region `fr-roub1`, yang dapat menambah latensi bagi pengguna di Pidie.

## Akun demo lokal

Seeder membuat akun demo dengan kata sandi `password`:

- Admin: `admin@warungpidie.test`
- Penjual: `umkm@warungpidie.test`
- Pembeli: `pembeli@warungpidie.test`

Akun pembeli dapat dibuat dari halaman Daftar. Jangan gunakan akun demo atau kata sandi tersebut di server publik.

## Fitur saat ini

- Halaman beranda, katalog dengan pencarian/filter/pengurutan/paginasi, detail produk, dan halaman toko.
- Registrasi pembeli/penjual, login, logout, serta dashboard berdasarkan peran.
- Akun pembeli mencakup profil/foto, perubahan dan reset kata sandi, alamat utama, statistik, filter pesanan, pembatalan pesanan yang belum diproses, serta konfirmasi pesanan diterima.
- Penjual dapat membuat toko dan melakukan CRUD produk termasuk unggah gambar.
- Keranjang tersimpan per pengguna; checkout memvalidasi dan mengunci stok, membuat pesanan serta catatan pembayaran, dan menyimpan alamat pengiriman.
- Pembeli dapat menyimpan favorit dan mengulas produk setelah pesanan berstatus selesai.
- Penjual dapat memperbarui pemenuhan produknya; admin dapat mengelola pengguna, katalog, kategori, toko, pesanan, ulasan, dan status pembayaran.
- Seeder berisi kategori, toko, dan produk contoh; menambahkan alamat contoh pada akun pembeli yang sudah ada, dan tidak membuat transaksi fiktif.

Reset kata sandi mengirim email melalui konfigurasi mail Laravel. Atur kredensial mail di `.env` untuk mengaktifkan pengiriman di lingkungan operasional.

Pembayaran transfer dan dompet digital dicatat untuk konfirmasi manual; gerbang pembayaran dan integrasi jasa kurir eksternal belum tersedia.
