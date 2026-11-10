# Desain UI/UX — Warung Digital Pidie

Dokumen ini berisi rancangan wireframe, mockup visual, dan prototype untuk halaman Beranda, Dashboard Pembeli, Dashboard Admin, dan Login. Rancangan mengikuti bahasa visual aplikasi yang sudah ada: navy sebagai warna utama, emas sebagai aksen, merah untuk identitas, kartu berujung membulat, dan Bahasa Indonesia.

Informasi paket source code, database, dan repository tersedia di [PENGEMBANGAN_APLIKASI.md](./PENGEMBANGAN_APLIKASI.md).

## 1. Tujuan dan pengguna

- **Beranda:** membantu pengunjung menemukan produk UMKM Pidie serta mengarahkan mereka untuk berbelanja atau masuk.
- **Dashboard pembeli:** menonjolkan status belanja, aktivitas pesanan, dan pintasan ke katalog atau favorit.
- **Dashboard admin:** memudahkan pemantauan pengguna, penjual, katalog, toko, dan pesanan melalui ringkasan serta tabel.
- **Login:** menyediakan formulir masuk yang mudah ditemukan, jalur pembeli/penjual, dan pengenalan merek lokal Pidie.

## 2. Wireframe

Wireframe berikut menjelaskan hierarki dan susunan konten. Label dalam `[kurung siku]` menunjukkan komponen, bukan isi final.

### Beranda

```text
┌──────────────────────────────────────────────────────────────────────────┐
│ [Pengumuman: dukung produk lokal]                                        │
├──────────────────────────────────────────────────────────────────────────┤
│ [Logo] [Beranda] [Produk] [Kategori] [Toko UMKM] [Cari...] [Keranjang]  │
├──────────────────────────────────────────────────────────────────────────┤
│ [Kicker UMKM PIDIE]                     │                                │
│ [Judul utama dan deskripsi]              │ [Visual produk/karya lokal]   │
│ [Jelajahi Produk] [Pelajari Keunggulan]  │ [Badge produk pilihan]        │
├──────────────────────────────────────────────────────────────────────────┤
│ [Kategori pilihan] ─ [Kategori] [Kategori] [Kategori] [Kategori]        │
├──────────────────────────────────────────────────────────────────────────┤
│ [Produk pilihan]                                      [Lihat semua]       │
│ [Gambar + nama + harga] [Gambar + nama + harga] [Gambar + nama + harga] │
└──────────────────────────────────────────────────────────────────────────┘
```

### Dashboard Pembeli

```text
┌──────────────────────────────────────────────────────────────────────────┐
│ [Navigasi situs dan pencarian]                                           │
├──────────────────────────────────────────────────────────────────────────┤
│ [Salam personal + Jelajahi Produk]                                       │
├──────────────────┬───────────────────────────────────────────────────────┤
│ [Profil pembeli] │ [Total pesanan] [Diproses] [Selesai] [Isi keranjang] │
│ [Ringkasan]      ├───────────────────────────────────────────────────────┤
│ [Pesanan]        │ [Pesanan terbaru]                      [Lihat semua] │
│ [Alamat]         │ [Nomor pesanan] [Tanggal] [Status] [Total]           │
│ [Favorit]        ├───────────────────────────────────────────────────────┤
│ [Profil]         │ [Pesan dukungan UMKM Pidie + CTA Jelajahi]           │
│                  ├───────────────────────────────────────────────────────┤
│                  │ [Produk favorit + kartu produk]                      │
└──────────────────┴───────────────────────────────────────────────────────┘
```

### Dashboard Admin

```text
┌──────────────────────────────────────────────────────────────────────────┐
│ [Header: Dashboard Admin] [Kelola Produk] [Tambah Kategori] [Toko]      │
├──────────────────────┬───────────────────────────────────────────────────┤
│ [Navigasi admin]     │ [Pengguna] [Penjual] [Produk]                    │
│ [Ringkasan]          │ [Kategori] [Toko]    [Pesanan]                   │
│ [Pengguna]           ├──────────────────────────────┬────────────────────┤
│ [Produk]             │ [Tabel pesanan terbaru]     │ [Grafik penjualan] │
│ [Kategori]           │                              │                    │
│ [Toko]               ├──────────────────────────────┴────────────────────┤
│ [Pesanan]            │ [Catatan informasi pengelolaan toko]             │
│ [Ulasan]             │                                                   │
└──────────────────────┴───────────────────────────────────────────────────┘
```

### Login

```text
┌──────────────────────────────────────────────────────────────────────────┐
│                                                                          │
│ [Panel cerita lokal Pidie]             │ [Logo + Warung Digital Pidie]  │
│ [Kicker: Cerita dari tanah Pidie]      │ [Selamat datang kembali]       │
│ [Bangga Produk Lokal]                  │ [Masuk ke Akun]                │
│ [Deskripsi singkat]                    │ [Tab Pembeli] [Tab Penjual]    │
│ [Gambar/ubin produk lokal]             │ [Email]                        │
│ [Kabupaten Pidie, Aceh]                │ [Kata sandi] [Lupa kata sandi] │
│                                        │ [Ingat saya]                    │
│                                        │ [Masuk] [Daftar sekarang]      │
└──────────────────────────────────────────────────────────────────────────┘
```

## 3. Mockup visual

Mockup menggunakan frame desktop 1440 px. Berkas SVG dapat dibuka di peramban dan diimpor satu per satu ke Figma (*File → Place image* atau seret berkas ke kanvas).

### Beranda

![Mockup desktop halaman beranda Warung Digital Pidie](docs/ui-ux/figma-assets/beranda.svg)

### Dashboard Pembeli

![Mockup desktop dashboard pembeli Warung Digital Pidie](docs/ui-ux/figma-assets/dashboard-pembeli.svg)

### Dashboard Admin

![Mockup desktop dashboard admin Warung Digital Pidie](docs/ui-ux/figma-assets/dashboard-admin.svg)

### Login

![Mockup desktop halaman login Warung Digital Pidie](docs/ui-ux/figma-assets/login.svg)

## 4. Prototype interaktif

Buka [prototype-ui-ux.html](docs/ui-ux/prototype.html) di peramban. Prototype menggabungkan empat layar dalam satu file mandiri dan menyediakan:

- navigasi tab dan tautan antarhalaman;
- pilihan tab jenis akun pembeli/penjual di halaman login;
- validasi isian email dan kata sandi sebelum simulasi login;
- pencarian katalog di layar beranda;
- kontrol demo dashboard untuk berpindah ke Beranda, Login, atau Admin.

Seluruh nama, angka, pesanan, dan produk dalam prototype adalah **data ilustrasi**, bukan data transaksi atau statistik aktual. Aksi autentikasi dan administrasi hanya simulasi lokal dan tidak mengirimkan data ke server.

## 5. Design system ringkas

| Elemen | Rancangan |
|---|---|
| Navy utama | `#12274D` — navigasi, panel utama, judul dashboard |
| Navy gelap | `#0B1C38` — latar gelap dan kontras |
| Emas | `#C9A24B` — tombol utama, ikon, sorotan |
| Merah identitas | `#B3162A` — penekanan merek dan status penting |
| Latar | `#F7F8FA` / `#FFFFFF` — latar dashboard dan kartu |
| Tipografi | Manrope untuk heading; DM Sans untuk isi. Fallback: Georgia dan Arial/sans-serif. |
| Komponen | Tombol CTA emas, kartu putih berborder lembut, status berupa badge, navigasi samping untuk dashboard. |
| Responsif | Grid dashboard turun menjadi satu kolom; navigasi dashboard menjadi gulir horizontal; katalog menyesuaikan jumlah kolom layar. |

## 6. Catatan Figma

Mockup disediakan sebagai empat SVG terpisah agar praktis diimpor dan diubah menjadi frame dasar di Figma. Prototype yang disertakan merupakan prototype HTML lokal; tautan prototype Figma yang dihosting tidak dibuat, karena perlu akses ke workspace/proyek Figma yang dituju.
