@props(['active' => 'dashboard'])
<div class="admin-navigation-shell" data-admin-navigation>
    <button class="admin-mobile-trigger" type="button" aria-expanded="false" aria-controls="adminSidebar" data-admin-navigation-trigger>
        <i class="bi bi-list" aria-hidden="true"></i> Menu Admin
    </button>
    <div class="admin-navigation-backdrop" data-admin-navigation-backdrop hidden></div>
    <aside class="admin-sidebar" id="adminSidebar" aria-label="Navigasi administrasi">
        <div class="admin-sidebar-profile">
            <span class="admin-sidebar-avatar" aria-hidden="true"><i class="bi bi-shield-lock"></i></span>
            <span><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></span>
        </div>
        <nav class="admin-sidebar-nav">
            <span class="admin-nav-group-label">Utama</span>
            <a href="{{ route('dashboard') }}" class="{{ $active === 'dashboard' ? 'active' : '' }}" @if($active === 'dashboard') aria-current="page" @endif><i class="bi bi-speedometer2"></i><span>Ringkasan</span></a>

            <span class="admin-nav-group-label">Manajemen</span>
            <a href="{{ route('admin.users') }}" class="{{ $active === 'users' ? 'active' : '' }}" @if($active === 'users') aria-current="page" @endif><i class="bi bi-people"></i><span>Pengguna</span></a>
            <a href="{{ route('admin.stores') }}" class="{{ $active === 'stores' ? 'active' : '' }}" @if($active === 'stores') aria-current="page" @endif><i class="bi bi-shop"></i><span>Penjual / Toko</span></a>
            <a href="{{ route('admin.products') }}" class="{{ $active === 'products' ? 'active' : '' }}" @if($active === 'products') aria-current="page" @endif><i class="bi bi-box-seam"></i><span>Produk</span></a>
            <a href="{{ route('admin.categories') }}" class="{{ $active === 'categories' ? 'active' : '' }}" @if($active === 'categories') aria-current="page" @endif><i class="bi bi-grid"></i><span>Kategori</span></a>

            <span class="admin-nav-group-label">Transaksi</span>
            <a href="{{ route('admin.orders') }}" class="{{ $active === 'orders' ? 'active' : '' }}" @if($active === 'orders') aria-current="page" @endif><i class="bi bi-receipt"></i><span>Pesanan</span></a>
            <a href="{{ route('admin.reviews') }}" class="{{ $active === 'reviews' ? 'active' : '' }}" @if($active === 'reviews') aria-current="page" @endif><i class="bi bi-star"></i><span>Ulasan</span></a>

            <span class="admin-nav-group-label">Sistem</span>
            <a href="{{ route('admin.shipping-rates') }}" class="{{ $active === 'shipping-rates' ? 'active' : '' }}" @if($active === 'shipping-rates') aria-current="page" @endif><i class="bi bi-sliders"></i><span>Pengaturan</span></a>
            <a href="{{ route('home') }}"><i class="bi bi-globe"></i><span>Lihat Website</span></a>
            <div class="admin-sidebar-divider" aria-hidden="true"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"><i class="bi bi-box-arrow-right"></i><span>Keluar</span></button>
            </form>
        </nav>
    </aside>
</div>
