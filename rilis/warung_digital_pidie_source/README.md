# Warung Digital Pidie

Marketplace untuk mempertemukan pembeli dengan UMKM lokal Kabupaten Pidie.

## Dokumen proyek

- [Analisis kebutuhan dan SRS](./Analisis_Kebutuhan.md)
- [Desain UI/UX, wireframe, mockup, dan prototype](./Desain_UI_UX.md)
- [Diagram sistem](./DOKUMENTASI_DIAGRAM.md)
- [Source code, database SQL, dan repository](./PENGEMBANGAN_APLIKASI.md)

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

Buka `http://127.0.0.1:8000`. Gambar katalog contoh memakai URL gambar eksternal; unggahan produk penjual disimpan di `storage/app/public`.
Isi `WDP_CONTACT_EMAIL`, `WDP_CONTACT_WHATSAPP`, `WDP_INSTAGRAM_URL`, dan `WDP_FACEBOOK_URL` di `.env` untuk mengaktifkan tautan kontak dan media sosial pada footer.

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
