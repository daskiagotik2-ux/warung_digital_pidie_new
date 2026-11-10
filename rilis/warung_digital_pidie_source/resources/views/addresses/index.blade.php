@extends('layouts.app')
@section('title', 'Alamat Pengiriman')
@section('content')
<section class="section-space account-page">
    <div class="container">
        <div class="account-layout">
            <x-account-navigation active="addresses" />
            <main class="account-content">
                <div class="section-heading">
                    <div><span class="section-kicker">Pengiriman lebih mudah</span><h1>Alamat Saya</h1><p>Kelola alamat yang digunakan saat checkout.</p></div>
                    <a class="btn btn-gold" href="{{ route('addresses.create') }}"><i class="bi bi-plus-lg me-2"></i>Tambah Alamat</a>
                </div>
                @forelse($addresses as $address)
                    <article class="address-card">
                        <div>
                            <div class="address-title"><strong>{{ $address->recipient }}</strong> @if($address->is_default)<span class="status-pill status-completed">Alamat utama</span>@endif</div>
                            <p>{{ $address->phone }}</p>
                            <p>{{ $address->address }}, {{ $address->district }}, {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}</p>
                        </div>
                        <div class="address-actions">
                            @unless($address->is_default)
                                <form action="{{ route('addresses.default', $address) }}" method="POST">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-primary">Jadikan utama</button></form>
                            @endunless
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('addresses.edit', $address) }}">Ubah</a>
                            <form action="{{ route('addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('Hapus alamat ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                        </div>
                    </article>
                @empty
                    <div class="empty-state"><span class="empty-icon"><i class="bi bi-geo-alt"></i></span><h2>Belum ada alamat</h2><p>Tambahkan alamat pengiriman agar checkout lebih cepat.</p><a class="btn btn-gold" href="{{ route('addresses.create') }}">Tambah Alamat</a></div>
                @endforelse
            </main>
        </div>
    </div>
</section>
@endsection
