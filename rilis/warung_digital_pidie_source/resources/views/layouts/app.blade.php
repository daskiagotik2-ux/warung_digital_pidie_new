<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Warung Digital Pidie') | Warung Digital Pidie</title>
    <meta name="description" content="@yield('meta_description', 'Belanja produk asli anak bangsa. Temukan produk berkualitas dari UMKM lokal Kabupaten Pidie.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <div class="announcement">
        <div class="container d-flex justify-content-center align-items-center gap-2 text-center">
            <i class="bi bi-stars"></i>
            <span>Selamat Datang di Warung Digital Pidie <span class="announcement-dash">—</span> Dukung Produk Lokal, Bangun Ekonomi Daerah.</span>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg site-nav sticky-top">
        <div class="container">
            <a class="navbar-brand brand-lockup" href="{{ route('home') }}">
                <img class="brand-logo" src="{{ asset('images/logo-aceh-pidie.jpg') }}" alt="Logo Aceh Pidie Pasar Digital Pidie">
                <span class="brand-name">WARUNG DIGITAL <b>PIDIE</b><small>Belanja Produk Asli Anak Bangsa</small></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav mx-auto">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Ringkasan</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.users') }}">Pengguna</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.products') }}">Produk</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.stores') }}">Toko</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders') }}">Pesanan</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kategori">Kategori</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#toko">Toko UMKM</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a></li>
                        @endif
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kategori">Kategori</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#toko">Toko UMKM</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a></li>
                    @endauth
                </ul>
                @guest
                    <form class="nav-search" action="{{ route('products.index') }}" method="GET" role="search">
                        <label class="visually-hidden" for="navProductSearch">Cari produk</label>
                        <input id="navProductSearch" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk..." autocomplete="off">
                        <button type="submit" aria-label="Cari produk"><i class="bi bi-search" aria-hidden="true"></i></button>
                    </form>
                @endguest
                @auth
                    @if(auth()->user()->role !== 'admin')
                        <form class="nav-search" action="{{ route('products.index') }}" method="GET" role="search">
                            <label class="visually-hidden" for="navProductSearch">Cari produk</label>
                            <input id="navProductSearch" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk..." autocomplete="off">
                            <button type="submit" aria-label="Cari produk"><i class="bi bi-search" aria-hidden="true"></i></button>
                        </form>
                    @endif
                @endauth
                <div class="nav-actions">
                    @if(!auth()->check() || auth()->user()->role !== 'admin')
                        <a class="nav-icon-link" href="{{ route('cart.index') }}" aria-label="Keranjang"><i class="bi bi-bag"></i><span>Keranjang</span>
                            @auth
                                @php
                                    $cartCount = auth()->user()->cart?->items()->sum('quantity') ?? 0;
                                @endphp
                                @if($cartCount)
                                    <b class="cart-badge">{{ $cartCount }}</b>
                                @endif
                            @endauth
                        </a>
                    @endif
                    @auth
                        @php
                            $navUser = auth()->user();
                            $navNameParts = preg_split('/\s+/u', trim($navUser->name), -1, PREG_SPLIT_NO_EMPTY);
                            $navFirstName = $navNameParts[0] ?? $navUser->name;
                            $navInitials = mb_strtoupper(mb_substr($navNameParts[0] ?? $navUser->name, 0, 1).(isset($navNameParts[1]) ? mb_substr($navNameParts[1], 0, 1) : ''));
                            $navDashboardUrl = $navUser->role === 'seller' ? route('seller.dashboard') : route('dashboard');
                            $navAccountActive = request()->routeIs('dashboard', 'account.*', 'orders.*', 'addresses.*', 'wishlist.*', 'seller.*', 'admin.*');
                        @endphp
                        <div class="nav-account {{ $navAccountActive ? 'is-account-active' : '' }}" data-account-menu>
                            <button class="nav-account-trigger" type="button" aria-haspopup="menu" aria-expanded="false" aria-controls="navAccountMenu" data-account-menu-trigger>
                                <span class="nav-account-avatar" aria-hidden="true">
                                    <span class="nav-account-initials @if(!$navUser->profile_photo_path) is-visible @endif">{{ $navInitials }}</span>
                                    @if($navUser->profile_photo_path)
                                        <img src="{{ asset('storage/'.$navUser->profile_photo_path) }}" alt="" data-account-avatar-image>
                                    @endif
                                    <span class="nav-account-online"></span>
                                </span>
                                <span class="nav-account-greeting"><small>Halo,</small><strong>{{ $navFirstName }}</strong></span>
                                <i class="bi bi-chevron-down nav-account-chevron" aria-hidden="true"></i>
                            </button>
                            @if($navAccountActive || $navUser->role === 'admin')
                                <span class="nav-account-badge">{{ $navUser->role === 'admin' ? 'Administrator' : 'Akun Pribadi' }}</span>
                            @endif
                            <div class="nav-account-dropdown" id="navAccountMenu" role="menu" aria-label="Menu akun" hidden>
                                <div class="nav-account-identity">
                                    <strong>{{ $navUser->name }}</strong>
                                    <span>{{ $navUser->email }}</span>
                                </div>
                                <div class="nav-account-divider" aria-hidden="true"></div>
                                @if($navUser->role === 'admin')
                                    <a href="{{ route('dashboard') }}" role="menuitem"><i class="bi bi-speedometer2"></i>Dashboard Admin</a>
                                    <a href="{{ route('account.edit') }}" role="menuitem"><i class="bi bi-person"></i>Profil Saya</a>
                                    <a href="{{ route('account.edit') }}#ubah-password" role="menuitem"><i class="bi bi-gear"></i>Pengaturan Akun</a>
                                    <a href="{{ route('home') }}" role="menuitem"><i class="bi bi-globe"></i>Lihat Website</a>
                                @elseif($navUser->role === 'seller')
                                    <a href="{{ $navDashboardUrl }}" role="menuitem"><i class="bi bi-grid"></i>Dashboard Penjual</a>
                                    <a href="{{ route('seller.products.index') }}" role="menuitem"><i class="bi bi-box-seam"></i>Produk Saya</a>
                                    <a href="{{ $navDashboardUrl }}#pesanan" role="menuitem"><i class="bi bi-receipt"></i>Pesanan Masuk</a>
                                    <a href="{{ route('seller.store.edit') }}" role="menuitem"><i class="bi bi-shop"></i>Profil Toko</a>
                                @else
                                    <a href="{{ $navDashboardUrl }}" role="menuitem"><i class="bi bi-grid"></i>Ringkasan</a>
                                    <a href="{{ route('account.edit') }}" role="menuitem"><i class="bi bi-person"></i>Profil Saya</a>
                                    <a href="{{ route('orders.index') }}" role="menuitem"><i class="bi bi-box-seam"></i>Pesanan Saya</a>
                                    <a href="{{ route('wishlist.index') }}" role="menuitem"><i class="bi bi-heart"></i>Wishlist</a>
                                @endif
                                <div class="nav-account-divider" aria-hidden="true"></div>
                                <form method="POST" action="{{ route('logout') }}" role="none">
                                    @csrf
                                    <button class="nav-account-logout" type="submit" role="menuitem"><i class="bi bi-box-arrow-right"></i>Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a class="btn btn-outline-navy btn-sm nav-guest-login" href="{{ route('login') }}">Masuk</a>
                        <a class="btn btn-gold btn-sm" href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if(session('success') || session('info') || $errors->any())
        <div class="container flash-wrap">
            @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>@endif
            @if(session('info'))<div class="alert alert-info alert-dismissible fade show" role="alert">{{ session('info') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>@endif
            @if($errors->any())<div class="alert alert-danger alert-dismissible fade show" role="alert">{{ $errors->first() }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>@endif
        </div>
    @endif

    @stack('intro')
    <main>@yield('content')</main>
    <footer class="site-footer">
        <div class="container">
            <div class="row gy-4 pb-5">
                <div class="col-lg-4">
                    <a class="brand-lockup footer-brand" href="{{ route('home') }}"><span class="brand-mark"><i class="bi bi-shop-window"></i></span><span class="brand-name">WARUNG DIGITAL <b>PIDIE</b><small>Belanja Produk Asli Anak Bangsa</small></span></a>
                    <p class="footer-copy mt-3">Ruang tumbuh untuk produk terbaik dari tangan kreatif masyarakat Pidie. Belanja lokal, bangun masa depan bersama.</p>
                    <div class="social-links">@if(config('marketplace.instagram_url'))<a href="{{ config('marketplace.instagram_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram"></i></a>@endif @if(config('marketplace.facebook_url'))<a href="{{ config('marketplace.facebook_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bi bi-facebook"></i></a>@endif @if(config('marketplace.contact_whatsapp'))<a href="https://wa.me/{{ preg_replace('/\D+/', '', config('marketplace.contact_whatsapp')) }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>@endif</div>
                </div>
                @if(auth()->check() && auth()->user()->role === 'admin')
                    <div class="col-6 col-lg-2"><h6>Administrasi</h6><a href="{{ route('dashboard') }}">Ringkasan</a><a href="{{ route('admin.users') }}">Pengguna</a><a href="{{ route('admin.stores') }}">Toko UMKM</a></div>
                    <div class="col-6 col-lg-2"><h6>Manajemen</h6><a href="{{ route('admin.products') }}">Produk</a><a href="{{ route('admin.categories') }}">Kategori</a><a href="{{ route('admin.orders') }}">Pesanan</a></div>
                @else
                    <div class="col-6 col-lg-2"><h6>Jelajahi</h6><a href="{{ route('products.index') }}">Semua Produk</a><a href="{{ route('home') }}#kategori">Kategori</a><a href="{{ route('home') }}#toko">Toko UMKM</a><a href="{{ route('home') }}#tentang">Tentang Kami</a></div>
                    <div class="col-6 col-lg-2"><h6>Bantuan</h6><a href="{{ route('orders.index') }}">Pesanan Saya</a><a href="{{ route('cart.index') }}">Keranjang</a><a href="{{ route('register') }}">Buka Toko</a><a href="{{ route('login') }}">Masuk</a></div>
                @endif
                <div class="col-lg-4"><h6>Mari Terhubung</h6><p class="footer-copy"><i class="bi bi-geo-alt me-2"></i>Kabupaten Pidie, Aceh</p><p class="footer-copy"><i class="bi bi-envelope me-2"></i>@if(config('marketplace.contact_email'))<a href="mailto:{{ config('marketplace.contact_email') }}">{{ config('marketplace.contact_email') }}</a>@else Email kontak belum diatur @endif</p><p class="footer-copy"><i class="bi bi-whatsapp me-2"></i>@if(config('marketplace.contact_whatsapp'))<a href="https://wa.me/{{ preg_replace('/\D+/', '', config('marketplace.contact_whatsapp')) }}" target="_blank" rel="noopener noreferrer">WhatsApp Warung Digital Pidie</a>@else Kontak WhatsApp belum diatur @endif</p></div>
            </div>
            <div class="footer-bottom"><span>&copy; {{ date('Y') }} Warung Digital Pidie. Tumbuh bersama produk lokal.</span><span>Dibuat dengan bangga di Pidie, Aceh <i class="bi bi-heart-fill text-danger"></i></span></div>
        </div>
    </footer>
    <div class="modal fade admin-confirm-modal" id="adminConfirmModal" tabindex="-1" aria-labelledby="adminConfirmTitle" aria-describedby="adminConfirmMessage" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h2 class="modal-title" id="adminConfirmTitle">Konfirmasi tindakan</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
                <div class="modal-body" id="adminConfirmMessage">Apakah Anda yakin ingin melanjutkan?</div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-navy" data-bs-dismiss="modal">Batal</button><button type="button" class="admin-confirm-submit" data-admin-confirm-submit>Ya, lanjutkan</button></div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
