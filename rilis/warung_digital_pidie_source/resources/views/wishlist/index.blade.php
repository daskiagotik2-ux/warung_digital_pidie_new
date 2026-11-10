@extends('layouts.app')
@section('title', 'Produk Favorit')
@section('content')
<section class="section-space account-page"><div class="container"><div class="account-layout"><x-account-navigation active="wishlist" /><main class="account-content"><div class="section-heading"><div><span class="section-kicker">Tersimpan untuk nanti</span><h1>Produk Favorit</h1><p>Produk lokal yang ingin kamu ingat.</p></div></div>
@if($favorites->isNotEmpty())
    <div class="row g-4">@foreach($favorites as $favorite)<div class="col-6 col-lg-3"><div class="favorite-card">@include('components.product-card', ['product' => $favorite->product])<form action="{{ route('wishlist.destroy', $favorite->product) }}" method="POST" class="favorite-remove">@csrf @method('DELETE')<button class="btn btn-outline-navy btn-sm w-100"><i class="bi bi-heartbreak me-1"></i> Hapus Favorit</button></form></div></div>@endforeach</div>
    <div class="mt-5">{{ $favorites->links() }}</div>
@else
    <div class="empty-state"><span class="empty-icon"><i class="bi bi-heart"></i></span><h2>Belum ada produk favorit</h2><p>Simpan produk pilihanmu dan temukan lagi kapan saja.</p><a href="{{ route('products.index') }}" class="btn btn-gold">Jelajahi Produk</a></div>
@endif
</main></div></section>
@endsection
