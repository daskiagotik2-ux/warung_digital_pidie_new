# Pengembangan Aplikasi — Warung Digital Pidie

Dokumen ini mencatat source code aplikasi, database, dan informasi repository. Distribusi source disiapkan tanpa `vendor`, `node_modules`, konfigurasi `.env` lokal, atau database SQLite lokal.

## 1. Source code Laravel

- **Folder proyek saat ini:** repository workspace ini.
- **Folder source bersih:** [rilis/warung_digital_pidie_source/](./rilis/warung_digital_pidie_source/)
- **Arsip source:** [warung_digital_pidie_source.zip](./rilis/warung_digital_pidie_source.zip)

Folder source dan arsip memuat kode Laravel, aset, migrasi, seeder, pengujian, dokumentasi, dan file `.env.example`. `vendor` serta `node_modules` dikecualikan dan perlu dipasang kembali di komputer pengembangan.

Untuk menjalankan aplikasi setelah mengekstrak atau membuka folder source, ikuti petunjuk di [README.md](./README.md).

## 2. Database

File skema MySQL/MariaDB tersedia di [warung_digital_pidie.sql](./warung_digital_pidie.sql) dan turut disalin ke folder source. File berisi definisi tabel dan riwayat migrasi untuk kedua belas migrasi Laravel; **file tidak memuat data akun, alamat, pesanan, token, ataupun data privat dari database lokal**.

### Pilihan A — Migrasi Laravel

Cara yang dianjurkan untuk membuat database pengembangan baru:

```bash
php artisan migrate --seed
```

Pastikan koneksi database sudah diatur di `.env` terlebih dahulu. Seeder menyediakan kategori, toko, produk, dan akun demo lokal.

### Pilihan B — Impor file SQL

File SQL membuat database `warung_digital_pidie` bila belum ada. Impor dari baris perintah MySQL/MariaDB:

```bash
mysql -u root -p < warung_digital_pidie.sql
```

Setelah impor, `.env` harus menunjuk ke database tersebut. File SQL hanya menyediakan skema kosong; jalankan seeder jika ingin mengisi data katalog demo. Jika skema telah diimpor, Laravel mengetahui riwayat migrasinya:

```bash
php artisan db:seed
```

Jangan gunakan kredensial akun demo untuk server publik. Jangan memasukkan `.env`, kata sandi, token, atau dump data pengguna/produksi ke repository.

## 3. Repository GitHub

**URL repository:** belum tersedia.

Pemeriksaan workspace ini tidak menemukan remote Git yang terkonfigurasi, dan pencarian repository publik dengan nama `warung_digital_pidie` tidak menemukan hasil. Karena pemilik dan visibilitas repository tidak dapat dipastikan dari workspace, tautan GitHub belum dapat dicantumkan atau diterbitkan tanpa URL repository yang dituju.

Setelah repository dibuat di akun GitHub pemilik proyek, tambahkan alamatnya dan unggah source menggunakan Git:

```bash
git remote add origin https://github.com/PEMILIK/warung_digital_pidie.git
git push -u origin main
```

Ganti `PEMILIK` dengan nama pengguna atau organisasi GitHub yang benar. Verifikasi `.env`, kredensial, token, dan data lokal tidak ikut di-commit. Folder `vendor` dan `node_modules` dikecualikan oleh `.gitignore`.
