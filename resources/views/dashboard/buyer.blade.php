@extends('layouts.app')
@section('title', 'Dashboard Pembeli')
@section('content')
<section class="section-space account-page dashboard-page">
    <div class="container">
        <header class="account-welcome">
            <div class="account-welcome-copy">
                <span class="account-welcome-kicker"><i class="bi bi-stars"></i> Ruang belanja lokalmu</span>
                <h1>Selamat datang kembali, <span>{{ auth()->user()->name }}</span>.</h1>
                <p>Temukan produk pilihan UMKM Pidie dan lanjutkan mendukung karya lokal.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-gold"><i class="bi bi-bag me-2"></i>Mulai Belanja</a>
            <span class="account-welcome-orb account-welcome-orb-one" aria-hidden="true"></span>
            <span class="account-welcome-orb account-welcome-orb-two" aria-hidden="true"></span>
        </header>
        <div class="account-layout">
            <x-account-navigation active="dashboard" />
            <main class="account-content">
                <div class="account-stat-grid">
                    <a href="{{ route('orders.index') }}" class="account-stat"><span class="account-stat-icon"><i class="bi bi-box-seam"></i></span><span class="account-stat-label">Total pesanan</span><strong>{{ $orderStats['total'] }}</strong></a>
                    <a href="{{ route('orders.index', ['status' => 'processing']) }}" class="account-stat"><span class="account-stat-icon"><i class="bi bi-arrow-repeat"></i></span><span class="account-stat-label">Sedang diproses</span><strong>{{ $orderStats['processing'] }}</strong></a>
                    <a href="{{ route('orders.index', ['status' => 'completed']) }}" class="account-stat"><span class="account-stat-icon"><i class="bi bi-check2-circle"></i></span><span class="account-stat-label">Pesanan selesai</span><strong>{{ $orderStats['completed'] }}</strong></a>
                    <a href="{{ route('cart.index') }}" class="account-stat"><span class="account-stat-icon"><i class="bi bi-bag"></i></span><span class="account-stat-label">Item di keranjang</span><strong>{{ $orderStats['cartItems'] }}</strong></a>
                </div>

                <div class="section-heading account-section-heading"><div><span class="section-kicker">Aktivitas belanja</span><h2>Pesanan Terbaru</h2></div><a href="{{ route('orders.index') }}" class="text-link">Lihat semua <i class="bi bi-arrow-right"></i></a></div>
                @forelse($orders as $order)
                    <a href="{{ route('orders.show', $order) }}" class="order-row"><span class="order-info"><b>{{ $order->order_number }}</b><small>{{ $order->created_at->format('d M Y') }}</small></span><span class="status-pill status-{{ $order->status }}">{{ ['pending' => 'Menunggu pembayaran', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$order->status] ?? ucfirst($order->status) }}</span><b class="order-price">Rp{{ number_format($order->total, 0, ',', '.') }}</b></a>
                @empty
                    <div class="empty-state account-empty-state">
                        <span class="empty-icon"><i class="bi bi-bag-heart"></i></span>
                        <h2>Belum ada pesanan</h2>
                        <p>Pesanan pertamamu mendukung UMKM Pidie akan tampil di sini.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-navy">Jelajahi Produk</a>
                    </div>
                @endforelse

                <aside class="account-local-promo">
                    <span class="account-local-promo-icon"><i class="bi bi-shop-window"></i></span>
                    <div><span>Dari Pidie, untuk Indonesia</span><h2>Setiap belanja ikut menguatkan UMKM lokal.</h2><p>Temukan cita rasa dan karya terbaik dari tangan kreatif masyarakat Pidie.</p></div>
                    <a href="{{ route('products.index') }}" class="btn btn-gold">Jelajahi Produk</a>
                </aside>

                <div class="section-heading account-section-heading"><div><span class="section-kicker">Pilihan tersimpan</span><h2>Produk Favorit</h2></div><a href="{{ route('wishlist.index') }}" class="text-link">Lihat semua <i class="bi bi-arrow-right"></i></a></div>
                <div class="row g-4">@forelse($favorites as $favorite)<div class="col-6 col-lg-3">@include('components.product-card', ['product' => $favorite->product])</div>@empty<div class="col-12"><div class="empty-state compact-empty">Produk favorit yang kamu simpan akan tampil di sini.</div></div>@endforelse</div>
            </main>
        </div>
    </div>
</section>
@endsection
