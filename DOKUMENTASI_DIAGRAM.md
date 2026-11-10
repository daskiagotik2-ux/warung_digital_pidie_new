# Diagram Sistem Warung Digital Pidie

Dokumen ini menggambarkan fitur dan struktur yang tersedia pada aplikasi saat ini. Diagram menggunakan Mermaid dan dapat dirender di pratinjau Markdown VS Code atau GitHub.

Dokumen analisis kebutuhan dan SRS tersedia di [Analisis_Kebutuhan.md](./Analisis_Kebutuhan.md).
Dokumen wireframe, mockup, dan prototype tersedia di [Desain_UI_UX.md](./Desain_UI_UX.md).
Petunjuk source code dan database tersedia di [PENGEMBANGAN_APLIKASI.md](./PENGEMBANGAN_APLIKASI.md).

## 1. Use case diagram

![Use case diagram Warung Digital Pidie](public/images/01-use-case.svg)

```mermaid
flowchart LR
    buyer[/"Pembeli"/]
    seller[/"Penjual"/]
    admin[/"Admin"/]

    subgraph system["Sistem Warung Digital Pidie"]
        ucCatalog(["Lihat dan cari produk"])
        ucStore(["Lihat toko"])
        ucRegister(["Daftar dan masuk"])
        ucAccount(["Kelola profil dan alamat"])
        ucCart(["Kelola keranjang dan favorit"])
        ucCheckout(["Checkout dan pilih pembayaran"])
        ucOrders(["Lihat dan kelola pesanan sendiri"])
        ucReview(["Tulis ulasan produk"])
        ucStoreProfile(["Kelola profil toko"])
        ucProducts(["Kelola produk"])
        ucFulfill(["Proses pesanan dan kirim barang"])
        ucUsers(["Kelola pengguna dan peran"])
        ucCatalogAdmin(["Kelola kategori dan produk"])
        ucStoresAdmin(["Kelola toko"])
        ucOrdersAdmin(["Kelola pesanan dan pembayaran"])
        ucShipping(["Atur tarif pengiriman"])
        ucReviews(["Moderasi ulasan"])
    end

    buyer --- ucCatalog
    buyer --- ucStore
    buyer --- ucRegister
    buyer --- ucAccount
    buyer --- ucCart
    buyer --- ucCheckout
    buyer --- ucOrders
    buyer --- ucReview

    seller --- ucRegister
    seller --- ucStoreProfile
    seller --- ucProducts
    seller --- ucFulfill

    admin --- ucRegister
    admin --- ucUsers
    admin --- ucCatalogAdmin
    admin --- ucStoresAdmin
    admin --- ucOrdersAdmin
    admin --- ucShipping
    admin --- ucReviews
```

## 2. Activity diagram — checkout

![Activity diagram checkout Warung Digital Pidie](public/images/02-activity-checkout.svg)

```mermaid
flowchart TD
    start([Mulai]) --> browse[Pembeli memilih produk]
    browse --> auth{Sudah masuk?}
    auth -- Tidak --> login[Daftar atau masuk]
    login --> browse
    auth -- Ya --> select{Checkout dari keranjang atau beli langsung}
    select --> items[Ambil produk dan jumlah]
    items --> address[Isi penerima dan alamat]
    address --> district[Pilih kecamatan dan metode pembayaran]
    district --> validate{Data valid, tarif tersedia, dan stok cukup?}
    validate -- Tidak --> error[Tampilkan kesalahan; pesanan tidak dibuat]
    error --> address
    validate -- Ya --> calculate[Hitung subtotal, ongkir, dan total]
    calculate --> createOrder[Buat pesanan dan item pesanan]
    createOrder --> inventory[Kurangi stok dan catat jumlah terjual]
    inventory --> payment[Buat pembayaran berstatus menunggu]
    payment --> saveAddress[Simpan alamat pengiriman]
    saveAddress --> clearCart{Checkout dari keranjang?}
    clearCart -- Ya --> emptyCart[Kosongkan item keranjang]
    clearCart -- Tidak --> confirmation
    emptyCart --> confirmation[Tampilkan pesanan berhasil dibuat]
    confirmation --> finish([Selesai])
```

## 3. ERD

![ERD Warung Digital Pidie](public/images/03-erd.svg)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
        string phone
        string profile_photo_path
        date date_of_birth
        string gender
    }
    STORES {
        bigint id PK
        bigint user_id FK,UK
        string name
        string slug UK
        string owner_name
        string district
        string logo
        string banner
        string whatsapp
        string contact_email
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        string icon
    }
    PRODUCTS {
        bigint id PK
        bigint store_id FK
        bigint category_id FK
        string name
        string slug UK
        bigint price
        int stock
        int sold_count
        boolean is_featured
    }
    CARTS {
        bigint id PK
        bigint user_id FK,UK
    }
    CART_ITEMS {
        bigint id PK
        bigint cart_id FK
        bigint product_id FK
        int quantity
    }
    ADDRESSES {
        bigint id PK
        bigint user_id FK
        string recipient
        string phone
        text address
        string district
        string province
        string city
        string postal_code
        boolean is_default
    }
    ORDERS {
        bigint id PK
        bigint user_id FK
        string order_number UK
        uuid checkout_token UK
        string status
        bigint subtotal
        bigint shipping_cost
        bigint total
        string recipient
        string phone
        text shipping_address
        string district
    }
    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        string product_name
        bigint price
        int quantity
        string status
        string courier_name
        string tracking_number
        string shipping_proof_path
        timestamp shipped_at
    }
    PAYMENTS {
        bigint id PK
        bigint order_id FK,UK
        string method
        string status
        bigint amount
    }
    REVIEWS {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
        int rating
        text comment
    }
    WISHLISTS {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
    }
    SHIPPING_RATES {
        bigint id PK
        string district UK
        bigint cost
    }

    USERS ||--o| STORES : owns
    USERS ||--o| CARTS : has
    USERS ||--o{ ADDRESSES : saves
    USERS ||--o{ ORDERS : places
    USERS ||--o{ REVIEWS : writes
    USERS ||--o{ WISHLISTS : saves
    STORES ||--o{ PRODUCTS : offers
    CATEGORIES ||--o{ PRODUCTS : classifies
    CARTS ||--o{ CART_ITEMS : contains
    PRODUCTS ||--o{ CART_ITEMS : selected_in
    ORDERS ||--|{ ORDER_ITEMS : contains
    PRODUCTS o|--o{ ORDER_ITEMS : referenced_by
    ORDERS ||--o| PAYMENTS : has
    PRODUCTS ||--o{ REVIEWS : receives
    PRODUCTS ||--o{ WISHLISTS : saved_in
```

`SHIPPING_RATES.district` dipakai untuk mencari tarif pengiriman, tetapi tidak menjadi foreign key pada tabel lain. Relasi produk ke item pesanan bersifat opsional karena `order_items.product_id` boleh null jika produk dihapus.

## 4. Class diagram

![Class diagram Warung Digital Pidie](public/images/04-class.svg)

```mermaid
classDiagram
    class User {
        +id
        +name
        +email
        +role
        +store()
        +cart()
        +orders()
        +addresses()
        +reviews()
        +wishlists()
    }
    class Store {
        +id
        +user_id
        +name
        +district
        +products()
    }
    class Category {
        +id
        +name
        +slug
        +products()
    }
    class Product {
        +id
        +store_id
        +category_id
        +name
        +price
        +stock
        +reviews()
        +cartItems()
        +orderItems()
        +wishlists()
    }
    class Cart {
        +id
        +user_id
        +items()
    }
    class CartItem {
        +id
        +cart_id
        +product_id
        +quantity
    }
    class Address {
        +id
        +user_id
        +recipient
        +address
        +district
        +is_default
    }
    class Order {
        +id
        +user_id
        +order_number
        +status
        +total
        +user()
        +items()
        +payment()
    }
    class OrderItem {
        +id
        +order_id
        +product_id
        +quantity
        +status
        +tracking_number
    }
    class Payment {
        +id
        +order_id
        +method
        +status
        +amount
    }
    class Review {
        +id
        +user_id
        +product_id
        +rating
        +comment
    }
    class Wishlist {
        +id
        +user_id
        +product_id
    }
    class ShippingRate {
        +id
        +district
        +cost
    }

    User "1" --> "0..1" Store : owns
    User "1" --> "0..1" Cart : has
    User "1" --> "*" Address : saves
    User "1" --> "*" Order : places
    User "1" --> "*" Review : writes
    User "1" --> "*" Wishlist : saves
    Store "1" --> "*" Product : offers
    Category "1" --> "*" Product : classifies
    Cart "1" --> "*" CartItem : contains
    Product "1" --> "*" CartItem : selected
    Order "1" --> "*" OrderItem : contains
    Product "0..1" --> "*" OrderItem : referenced_by
    Order "1" --> "0..1" Payment : has
    Product "1" --> "*" Review : receives
    Product "1" --> "*" Wishlist : saved_in
```

## 5. DFD konteks

![DFD konteks Warung Digital Pidie](public/images/05-dfd-context.svg)

```mermaid
flowchart LR
    buyer[/"Pembeli"/]
    seller[/"Penjual"/]
    admin[/"Admin"/]
    mail[/"Layanan email<br/>(reset kata sandi)"/]
    system(("Sistem Warung Digital Pidie"))

    buyer -->|"Pendaftaran, login, pencarian, keranjang, checkout, ulasan"| system
    system -->|"Katalog, status pesanan, konfirmasi, riwayat, tautan reset"| buyer
    seller -->|"Profil toko, produk, pembaruan pemenuhan pesanan"| system
    system -->|"Dashboard dan daftar pesanan penjual"| seller
    admin -->|"Pengelolaan pengguna, katalog, toko, tarif, pesanan, ulasan"| system
    system -->|"Data dan status operasional"| admin
    system -->|"Permintaan email reset kata sandi"| mail
    mail -->|"Hasil pengiriman email reset"| system
```

## 6. DFD level 0

![DFD level 0 Warung Digital Pidie](public/images/06-dfd-level-0.svg)

```mermaid
flowchart LR
    buyer[/"Pembeli"/]
    seller[/"Penjual"/]
    admin[/"Admin"/]
    mail[/"Layanan email"/]

    p1(("1. Autentikasi dan akun"))
    p2(("2. Katalog dan toko"))
    p3(("3. Keranjang dan checkout"))
    p4(("4. Pemenuhan pesanan"))
    p5(("5. Administrasi"))
    p6(("6. Favorit dan ulasan"))

    d1[("D1 Pengguna dan alamat")]
    d2[("D2 Toko, kategori, produk")]
    d3[("D3 Keranjang")]
    d4[("D4 Pesanan, item, pembayaran")]
    d5[("D5 Tarif pengiriman")]
    d6[("D6 Favorit dan ulasan")]

    buyer -->|"Data daftar, login, profil, alamat"| p1
    p1 <-->|"Akun dan alamat"| d1
    p1 -->|"Status akun dan sesi"| buyer
    p1 -->|"Email reset"| mail

    buyer -->|"Pencarian dan permintaan produk"| p2
    p2 <-->|"Data toko, kategori, produk"| d2
    p2 -->|"Katalog dan detail toko/produk"| buyer
    seller -->|"Profil toko dan data produk"| p2
    p2 -->|"Ringkasan toko dan produk"| seller

    buyer -->|"Perubahan keranjang dan data checkout"| p3
    p3 <-->|"Item keranjang"| d3
    p3 -->|"Baca dan simpan pesanan, item, pembayaran"| d4
    p3 -->|"Baca tarif kecamatan"| d5
    p3 -->|"Ringkasan pesanan dan total"| buyer
    p3 -->|"Pengurangan stok"| d2

    seller -->|"Status pemrosesan, kurir, resi, bukti kirim"| p4
    p4 <-->|"Data pesanan dan item"| d4
    p4 -->|"Status dan detail pengiriman"| buyer
    p4 -->|"Daftar dan ringkasan pesanan"| seller
    buyer -->|"Konfirmasi diterima atau pembatalan"| p4

    admin -->|"Perubahan pengguna, katalog, toko, tarif, pesanan, ulasan"| p5
    p5 <-->|"Pengguna dan alamat"| d1
    p5 <-->|"Toko, kategori, produk"| d2
    p5 <-->|"Pesanan, item, pembayaran"| d4
    p5 <-->|"Tarif pengiriman"| d5
    p5 <-->|"Data ulasan"| d6
    p5 -->|"Data dan status terkelola"| admin

    buyer -->|"Simpan atau tulis ulasan"| p6
    p6 <-->|"Favorit dan ulasan"| d6
    p6 -->|"Daftar favorit dan hasil ulasan"| buyer
    p6 -->|"Validasi produk dan pesanan selesai"| d4
    p6 -->|"Data ulasan untuk moderasi"| p5
```

Pembayaran transfer dan dompet digital dicatat untuk konfirmasi manual. Sistem saat ini tidak mengirim transaksi ke gerbang pembayaran maupun layanan kurir eksternal.
