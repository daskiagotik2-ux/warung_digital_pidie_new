@extends('layouts.app')
@section('title', $store->name)
@section('content')
<section class="store-hero"><div class="container"><div class="store-profile"><span class="store-monogram">{{ mb_substr($store->name, 0, 1) }}</span><div><span class="section-kicker">Toko UMKM Pidie</span><h1>{{ $store->name }}</h1><p><i class="bi bi-geo-alt"></i> {{ $store->district }}, Kabupaten Pidie</p></div><div class="ms-auto store-profile-count"><b>{{ $store->products()->count() }}</b><span>Produk lokal</span></div></div><p class="store-profile-description">{{ $store->description }}</p></div></section>
<section class="section-space"><div class="container"><div class="section-heading"><div><h2>Produk dari {{ $store->name }}</h2><p>Dibuat dengan sepenuh hati oleh {{ $store->owner_name }}.</p></div></div><div class="row g-4">@forelse($products as $product)<div class="col-6 col-lg-3">@include('components.product-card', ['product' => $product])</div>@empty<div class="col-12"><div class="empty-state">Toko ini belum memiliki produk.</div></div>@endforelse</div><div class="mt-5">{{ $products->links() }}</div></div></section>
@endsection
