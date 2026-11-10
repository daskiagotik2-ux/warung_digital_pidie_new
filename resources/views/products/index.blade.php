@extends('layouts.app')
@section('title', 'Jelajahi Produk UMKM Pidie')
@section('content')
<section class="page-hero"><div class="container"><span class="section-kicker">Katalog Warung Digital</span><h1>Temukan produk <em>lokal favoritmu.</em></h1><p>Dari tangan kreatif masyarakat Pidie, langsung ke rumahmu.</p>
    <form action="{{ route('products.index') }}" method="GET" class="catalog-search"><i class="bi bi-search"></i><input name="q" value="{{ $filters['q'] ?? '' }}" type="search" placeholder="Cari kopi, makanan, kerajinan..." aria-label="Cari produk"><button class="btn btn-gold">Cari Produk</button></form>
</div></section>
<section class="section-space catalog-section"><div class="container"><form method="GET" action="{{ route('products.index') }}" class="filter-bar">
    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari produk...">
    <select name="category"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>@endforeach</select>
    <select name="district"><option value="">Semua daerah</option>@foreach($districts as $district)<option value="{{ $district }}" @selected(($filters['district'] ?? '') === $district)>{{ $district }}</option>@endforeach</select>
    <input type="number" name="min_price" min="0" value="{{ $filters['min_price'] ?? '' }}" placeholder="Harga min">
    <input type="number" name="max_price" min="0" value="{{ $filters['max_price'] ?? '' }}" placeholder="Harga maks">
    <select name="sort"><option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Terbaru</option><option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Harga terendah</option><option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Harga tertinggi</option><option value="bestselling" @selected(($filters['sort'] ?? '') === 'bestselling')>Terlaris</option></select>
    <button class="btn btn-gold">Terapkan</button>
</form>
<div class="catalog-summary"><span>Menampilkan <b>{{ $products->total() }} produk</b> pilihan lokal</span><a href="{{ route('products.index') }}" class="text-link">Hapus filter <i class="bi bi-x"></i></a></div>
<div class="row g-4">@forelse($products as $product)<div class="col-6 col-lg-3">@include('components.product-card', ['product' => $product])</div>@empty<div class="col-12"><div class="empty-state"><i class="bi bi-search"></i><h3>Produk belum ditemukan</h3><p>Coba ubah kata pencarian atau filter pilihanmu.</p><a class="btn btn-gold" href="{{ route('products.index') }}">Lihat semua produk</a></div></div>@endforelse</div>
<div class="mt-5">{{ $products->links() }}</div></div></section>
@endsection
