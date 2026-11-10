# Analisis Kebutuhan dan SRS

## 1. Latar belakang

Kabupaten Pidie memiliki pelaku UMKM dengan produk dan karakteristik yang beragam. Agar calon pelanggan dapat menemukan produk-produk tersebut melalui satu kanal, Warung Digital Pidie dikembangkan sebagai marketplace yang mempertemukan pembeli dengan toko UMKM. Aplikasi menyediakan katalog produk dan toko, alur pemesanan, serta sarana bagi penjual dan admin untuk mengelola kegiatan marketplace.

Dokumen ini mencatat alasan pengembangan, masalah yang hendak dijawab, kebutuhan sistem, dan spesifikasi kebutuhan perangkat lunak (*Software Requirements Specification* atau SRS). SRS ini disusun berdasarkan fitur yang tersedia dan dokumentasi proyek; uraian tentang tantangan UMKM di bawah merupakan alasan dan sasaran sistem, bukan klaim hasil survei atau statistik lapangan.

Rancangan wireframe, mockup, dan prototype untuk halaman utama tersedia dalam [Desain_UI_UX.md](./Desain_UI_UX.md).
Petunjuk source code dan database tersedia dalam [PENGEMBANGAN_APLIKASI.md](./PENGEMBANGAN_APLIKASI.md).

## 2. Masalah dan alasan marketplace dibutuhkan

Tanpa kanal bersama, calon pembeli dapat kesulitan menemukan produk UMKM yang tersebar di berbagai toko dan kanal promosi. Informasi produk, harga, ketersediaan, dan cara memesan juga berpotensi disampaikan secara terpisah. Bagi penjual, mengelola katalog, pesanan, dan informasi pengiriman tanpa alur yang terpusat dapat menambah pekerjaan manual. Pembeli dan penjual pun membutuhkan cara yang lebih jelas untuk melihat ringkasan serta status pesanan.

Marketplace dibutuhkan UMKM Pidie untuk:

1. **Meningkatkan keterlihatan produk lokal:** menyajikan produk dan toko dalam katalog yang dapat dicari dan dijelajahi pembeli.
2. **Memperluas akses calon pembeli:** menyediakan etalase daring yang dapat dibuka tanpa harus datang langsung ke toko.
3. **Memusatkan informasi dan transaksi:** menghubungkan detail produk, keranjang, checkout, pembayaran, dan riwayat pesanan dalam satu alur.
4. **Mendukung kemandirian penjual:** menyediakan sarana untuk membuat profil toko, memperbarui katalog, dan memproses pesanan.
5. **Membantu pengelolaan marketplace:** menyediakan fungsi admin untuk mengelola pengguna, katalog, toko, pesanan, tarif pengiriman, dan ulasan.
6. **Membangun kepercayaan dan informasi layanan:** menampilkan status pesanan, informasi pengiriman, serta ulasan dari pembeli yang memenuhi syarat.

## 3. Tujuan dan ruang lingkup

Tujuan sistem adalah menyediakan marketplace berbasis web yang menghubungkan pembeli dan UMKM, mendukung pengelolaan pesanan dari checkout sampai pemenuhan, serta memberi admin kendali operasional.

### Termasuk dalam ruang lingkup

- Katalog, pencarian, filter, pengurutan, detail produk, dan halaman toko.
- Akun pembeli dan penjual, profil pembeli, alamat, serta dashboard berdasarkan peran.
- Pengelolaan toko dan produk oleh penjual.
- Keranjang, checkout, pemeriksaan stok, tarif pengiriman, pesanan, dan pencatatan pembayaran.
- Riwayat dan status pesanan, pemenuhan pesanan oleh penjual, favorit, dan ulasan.
- Pengelolaan pengguna, katalog, toko, pesanan, pembayaran, tarif pengiriman, dan moderasi ulasan oleh admin.

### Tidak termasuk dalam ruang lingkup saat ini

- Pemrosesan pembayaran otomatis melalui *payment gateway*. Transfer bank dan dompet digital dicatat untuk konfirmasi manual.
- Pemesanan kurir, pelacakan, atau penghitungan ongkir melalui layanan kurir eksternal. Informasi kurir dan resi dikelola dalam proses pemenuhan; tarif pengiriman menggunakan data kecamatan yang tersedia di sistem.
- Pengembalian dana otomatis, percakapan langsung, dan integrasi sistem eksternal lainnya.

## 4. Pengguna dan kebutuhan

| Pengguna | Kebutuhan utama |
|---|---|
| Pengunjung | Menjelajahi katalog, mencari produk, melihat detail produk dan toko, serta mendaftar atau masuk untuk menggunakan fitur transaksi. |
| Pembeli | Mengelola profil dan alamat; menyimpan produk; melakukan checkout; memilih metode pembayaran; memantau, membatalkan pesanan yang memenuhi syarat, mengonfirmasi penerimaan, dan memberi ulasan yang memenuhi syarat. |
| Penjual | Membuat dan mengelola toko serta produknya; melihat pesanan untuk produknya; memperbarui status pemenuhan dan informasi pengiriman. |
| Admin | Mengelola pengguna, kategori, produk, toko, pesanan, status pembayaran, tarif pengiriman, dan ulasan. |

## 5. Kebutuhan sistem

### 5.1 Kebutuhan perangkat lunak dan lingkungan

- Aplikasi diakses melalui peramban web modern dengan koneksi ke server aplikasi.
- Lingkungan pengembangan mengikuti prasyarat proyek: PHP 8.1 atau lebih baru, Composer, dan Node.js.
- Database menggunakan MySQL; SQLite dapat digunakan untuk pengembangan cepat sesuai dokumentasi proyek.
- Pengiriman email reset kata sandi memerlukan konfigurasi mail Laravel di lingkungan operasional.
- Berkas gambar yang diunggah memerlukan penyimpanan aplikasi yang dapat ditulis dan tautan penyimpanan publik yang dikonfigurasi.

### 5.2 Kebutuhan data

Sistem menyimpan data pengguna dan peran, toko, kategori, produk dan stok, keranjang, alamat, pesanan dan item pesanan, pembayaran, tarif pengiriman, favorit, serta ulasan. Data pesanan perlu menyimpan ringkasan item dan harga saat pembelian agar informasi transaksi tetap dapat ditampilkan kemudian. Data akun dan transaksi hanya boleh diakses sesuai peran dan kepemilikan.

### 5.3 Aturan bisnis utama

1. Pengguna harus masuk untuk mengakses fitur akun dan transaksi.
2. Penjual hanya dapat mengelola toko, produk, dan pemenuhan pesanan yang menjadi kewenangannya.
3. Pembeli hanya dapat melihat dan mengubah data akun, alamat, keranjang, dan pesanan miliknya.
4. Checkout hanya berhasil jika data wajib valid, tarif kecamatan tersedia, dan stok mencukupi. Pesanan yang berhasil dibuat mencatat item, total, dan pembayaran berstatus menunggu; stok diperbarui dan item keranjang checkout dikosongkan.
5. Pembatalan hanya tersedia untuk pesanan yang belum diproses sesuai aturan aplikasi.
6. Pembeli hanya dapat mengulas produk setelah pesanan terkait berstatus selesai.
7. Pembayaran transfer dan dompet digital memerlukan konfirmasi manual; sistem tidak memproses pembayaran secara otomatis.

## 6. SRS — Spesifikasi kebutuhan perangkat lunak

### 6.1 Gambaran produk

Warung Digital Pidie adalah aplikasi marketplace berbasis web. Pembeli berinteraksi dengan katalog dan pesanan; penjual mengelola toko, produk, dan pemenuhan; admin mengelola data serta operasi marketplace. Sistem menyimpan transaksi dan statusnya dalam basis data aplikasi.

### 6.2 Kebutuhan fungsional

#### A. Pengunjung dan autentikasi

| ID | Kebutuhan |
|---|---|
| FR-01 | Sistem harus menampilkan katalog, halaman toko, dan detail produk kepada pengunjung. |
| FR-02 | Sistem harus menyediakan pencarian, filter, pengurutan, dan paginasi katalog. |
| FR-03 | Sistem harus mengizinkan pendaftaran akun pembeli atau penjual dan autentikasi pengguna terdaftar. |
| FR-04 | Sistem harus menyediakan proses reset kata sandi melalui email apabila layanan email telah dikonfigurasi. |

#### B. Pembeli

| ID | Kebutuhan |
|---|---|
| FR-10 | Sistem harus mengizinkan pembeli memperbarui profil, foto, kata sandi, dan alamat, termasuk memilih alamat utama. |
| FR-11 | Sistem harus menyediakan keranjang per pengguna untuk menambah, mengubah jumlah, dan menghapus item. |
| FR-12 | Sistem harus mengizinkan pembeli menyimpan dan menghapus produk favorit. |
| FR-13 | Sistem harus menyediakan checkout dari keranjang dan pembelian langsung, serta meminta informasi penerima, alamat, kecamatan, dan metode pembayaran. |
| FR-14 | Sistem harus memvalidasi data checkout, tarif kecamatan, dan ketersediaan stok sebelum membuat pesanan. Jika pemeriksaan gagal, sistem tidak boleh membuat pesanan. |
| FR-15 | Sistem harus menghitung subtotal, ongkos kirim, dan total, lalu menyimpan pesanan beserta item dan catatan pembayaran berstatus menunggu. |
| FR-16 | Sistem harus menampilkan riwayat dan status pesanan milik pembeli. |
| FR-17 | Sistem harus mengizinkan pembeli membatalkan pesanan yang belum diproses dan mengonfirmasi pesanan diterima sesuai aturan status aplikasi. |
| FR-18 | Sistem harus mengizinkan pembeli yang memenuhi syarat menulis ulasan produk dan melihat ulasan yang tersedia. |

#### C. Penjual

| ID | Kebutuhan |
|---|---|
| FR-20 | Sistem harus mengizinkan penjual membuat dan memperbarui profil toko. |
| FR-21 | Sistem harus mengizinkan penjual membuat, membaca, memperbarui, dan menghapus produk yang menjadi kewenangannya, termasuk mengelola harga, stok, kategori, dan gambar. |
| FR-22 | Sistem harus menampilkan kepada penjual daftar dan ringkasan pesanan yang terkait dengan produk tokonya. |
| FR-23 | Sistem harus mengizinkan penjual memperbarui status pemenuhan dan mencatat informasi kurir, nomor resi, bukti pengiriman, serta waktu pengiriman jika tersedia. |
| FR-24 | Sistem harus membatasi akses penjual agar tidak dapat mengubah toko atau produk milik penjual lain. |

#### D. Admin

| ID | Kebutuhan |
|---|---|
| FR-30 | Sistem harus menyediakan dashboard dan fungsi pengelolaan pengguna serta perannya. |
| FR-31 | Sistem harus mengizinkan admin mengelola kategori, produk, dan toko. |
| FR-32 | Sistem harus mengizinkan admin melihat dan mengelola pesanan serta status pembayaran. |
| FR-33 | Sistem harus mengizinkan admin mengelola tarif pengiriman berdasarkan kecamatan. |
| FR-34 | Sistem harus mengizinkan admin meninjau dan memoderasi ulasan. |
| FR-35 | Sistem harus membatasi fungsi administrasi hanya untuk akun dengan peran admin. |

### 6.3 Kebutuhan nonfungsional

| ID | Kebutuhan |
|---|---|
| NFR-01 — Keamanan | Sistem harus mengharuskan autentikasi untuk fungsi akun dan membatasi data serta tindakan berdasarkan peran dan kepemilikan. |
| NFR-02 — Validasi | Sistem harus memvalidasi masukan dan menampilkan pesan yang membantu pengguna memperbaiki kesalahan tanpa membuat transaksi yang tidak valid. |
| NFR-03 — Integritas transaksi | Checkout harus menjaga konsistensi jumlah stok, item pesanan, total, catatan pembayaran, dan keranjang, termasuk saat permintaan bersamaan diproses. |
| NFR-04 — Privasi | Data profil, alamat, dan pesanan harus hanya ditampilkan kepada pemiliknya dan petugas yang berwenang. |
| NFR-05 — Kemudahan penggunaan | Antarmuka dan pesan penting harus menggunakan Bahasa Indonesia yang jelas serta membedakan alur pembeli, penjual, dan admin. |
| NFR-06 — Kompatibilitas | Fitur utama harus dapat digunakan melalui peramban web modern pada perangkat desktop maupun layar ponsel. |
| NFR-07 — Keandalan operasional | Kesalahan konfigurasi layanan eksternal, seperti email, harus dapat dikenali dan tidak boleh ditampilkan seolah-olah pengiriman berhasil. |
| NFR-08 — Pemeliharaan | Data katalog, tarif, dan status operasional harus dikelola melalui fungsi aplikasi sesuai kewenangan, bukan dengan mengubah kode untuk setiap pembaruan rutin. |

### 6.4 Antarmuka dan batasan eksternal

- **Antarmuka pengguna:** halaman web untuk katalog, akun, keranjang, checkout, dashboard penjual, dan administrasi.
- **Antarmuka email:** layanan email Laravel untuk reset kata sandi; bergantung pada konfigurasi server.
- **Antarmuka pembayaran:** tidak ada integrasi gateway; pencatatan dan konfirmasi pembayaran dilakukan secara manual.
- **Antarmuka pengiriman:** tidak ada integrasi kurir; tarif yang digunakan berasal dari data kecamatan dan rincian pengiriman dicatat dalam alur pemenuhan.
- **Penyimpanan media:** gambar unggahan produk, profil, atau bukti pengiriman bergantung pada konfigurasi penyimpanan aplikasi.

## 7. Kriteria penerimaan ringkas

1. Pengunjung dapat membuka katalog, mencari produk, dan melihat detail produk tanpa harus masuk.
2. Pembeli dapat memasukkan produk ke keranjang dan menyelesaikan checkout jika alamat, tarif, dan stok valid; ringkasan pesanan dan status pembayaran dapat dilihat setelahnya.
3. Checkout dengan stok tidak cukup atau tarif kecamatan yang tidak tersedia menampilkan kesalahan dan tidak menghasilkan pesanan.
4. Penjual dapat mengelola produknya sendiri dan memperbarui pemenuhan pesanan terkait, tetapi tidak dapat mengelola data penjual lain.
5. Admin dapat mengelola data operasional sesuai FR-30 sampai FR-35, sementara pembeli dan penjual tidak dapat mengakses fungsi admin.
6. Pembeli dapat mengulas produk setelah pesanan selesai; ulasan tanpa pesanan yang memenuhi syarat ditolak.
7. Pembayaran tidak dilaporkan sebagai otomatis terkonfirmasi karena konfirmasi dilakukan secara manual.

## 8. Catatan pengembangan

Kebutuhan pada dokumen ini memisahkan kemampuan yang dijelaskan sebagai fitur aplikasi dari layanan yang belum terintegrasi. Jika cakupan dikembangkan—misalnya menambahkan gateway pembayaran, integrasi kurir, target kinerja terukur, atau kebutuhan aksesibilitas khusus—persyaratan dan kriteria penerimaan terkait perlu ditetapkan dan diuji tersendiri.
