@props(['active' => ''])
<aside class="account-sidebar">
    <div class="account-mini-profile">
        <span class="account-mini-avatar" aria-hidden="true">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
        <span class="account-mini-profile-copy">
            <strong>{{ auth()->user()->name }}</strong>
            <small>{{ auth()->user()->email }}</small>
        </span>
    </div>
    <nav class="account-navigation" aria-label="Navigasi akun">
        <a class="{{ $active === 'dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}" @if($active === 'dashboard') aria-current="page" @endif><i class="bi bi-grid"></i> Ringkasan</a>
        <a class="{{ $active === 'profile' ? 'active' : '' }}" href="{{ route('account.edit') }}" @if($active === 'profile') aria-current="page" @endif><i class="bi bi-person"></i> Profil Saya</a>
        <a class="{{ $active === 'orders' ? 'active' : '' }}" href="{{ route('orders.index') }}" @if($active === 'orders') aria-current="page" @endif><i class="bi bi-box-seam"></i> Pesanan Saya</a>
        <a class="{{ $active === 'addresses' ? 'active' : '' }}" href="{{ route('addresses.index') }}" @if($active === 'addresses') aria-current="page" @endif><i class="bi bi-geo-alt"></i> Alamat</a>
        <a class="{{ $active === 'wishlist' ? 'active' : '' }}" href="{{ route('wishlist.index') }}" @if($active === 'wishlist') aria-current="page" @endif><i class="bi bi-heart"></i> Wishlist</a>
        <div class="account-navigation-divider" aria-hidden="true"></div>
        <a href="{{ route('account.edit') }}#ubah-password"><i class="bi bi-shield-lock"></i> Ubah Password</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><i class="bi bi-box-arrow-right"></i> Keluar</button>
        </form>
    </nav>
</aside>
