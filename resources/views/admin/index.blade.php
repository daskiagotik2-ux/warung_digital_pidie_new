@extends('layouts.app')
@section('title', 'Admin · '.$title)
@section('content')
<section class="admin-page"><div class="container">
    <header class="admin-subpage-header"><div><span class="section-kicker"><i class="bi bi-shield-check"></i> Panel administrasi</span><h1>{{ $title }}</h1><p>Kelola data dan aktivitas Warung Digital Pidie.</p></div><a href="{{ route('dashboard') }}" class="btn btn-outline-navy"><i class="bi bi-arrow-left"></i> Ringkasan</a></header>
    <div class="admin-workspace">
    <x-admin-navigation :active="$type" />
    <main class="admin-page-content">

    @if($type === 'shipping-rates')
        <p class="payment-disclaimer mt-3"><i class="bi bi-info-circle"></i> Tarif awal Rp15.000 per kecamatan adalah nilai sementara, bukan tarif resmi kurir. Biaya diterapkan sekali per checkout; perubahan hanya berlaku untuk pesanan baru.</p>
    @endif
    @if($type === 'categories')
        <form action="{{ route('admin.categories.store') }}" method="POST" class="admin-create-form" id="create-category">@csrf<label>Nama kategori<input name="name" required maxlength="100" placeholder="Contoh: Makanan Tradisional"></label><label>Ikon Bootstrap<input name="icon" value="bi-bag" required maxlength="50"></label><button class="btn btn-gold"><i class="bi bi-plus-lg"></i> Tambah Kategori</button></form>
    @endif
    <div class="table-responsive dashboard-table-wrap mt-4"><table class="table dashboard-table"><thead><tr>
        @if($type === 'users')<th>Nama</th><th>Email</th><th>Peran</th><th>Terdaftar</th><th>Kelola</th>
        @elseif($type === 'categories')<th>Kategori</th><th>Slug</th><th>Produk</th><th>Ubah nama / ikon</th><th>Aksi</th>
        @elseif($type === 'products')<th>Produk</th><th>Toko</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th>
        @elseif($type === 'stores')<th>Toko</th><th>Pemilik</th><th>Lokasi</th><th>Produk</th><th>Aksi</th>
        @elseif($type === 'shipping-rates')<th>Kecamatan tujuan</th><th>Tarif per checkout</th>
        @elseif($type === 'orders')<th>Pesanan</th><th>Pembeli</th><th>Total</th><th>Status pesanan</th><th>Status pembayaran</th><th>Simpan</th>
        @else<th>Ulasan</th><th>Pembeli</th><th>Produk</th><th>Rating</th><th>Tanggal</th><th>Aksi</th>@endif
    </tr></thead><tbody>
    @forelse($rows as $row)
        @if($type === 'users')
            <tr><td>{{ $row->name }}</td><td>{{ $row->email }}</td><td>{{ $row->role }}</td><td>{{ $row->created_at->format('d M Y') }}</td><td>
                @if($row->id !== auth()->id())<form action="{{ route('admin.users.update', $row) }}" method="POST" class="admin-inline-form">@csrf @method('PATCH')<select name="role"><option value="buyer" @selected($row->role === 'buyer')>Pembeli</option><option value="seller" @selected($row->role === 'seller')>Penjual</option><option value="admin" @selected($row->role === 'admin')>Admin</option></select><button class="table-action">Ubah</button></form><form action="{{ route('admin.users.destroy', $row) }}" method="POST" data-confirm-message="Pengguna {{ $row->name }} akan dihapus. Tindakan ini tidak dapat dibatalkan.">@csrf @method('DELETE')<button class="table-action table-danger">Hapus</button></form>@else<span class="text-muted">Akun aktif</span>@endif
            </td></tr>
        @elseif($type === 'categories')
            <tr><td>{{ $row->name }}</td><td>{{ $row->slug }}</td><td>{{ $row->products_count }}</td><td><form action="{{ route('admin.categories.update', $row) }}" method="POST" class="admin-inline-form">@csrf @method('PATCH')<input name="name" value="{{ $row->name }}" required><input name="icon" value="{{ $row->icon }}" required><button class="table-action">Simpan</button></form></td><td><form action="{{ route('admin.categories.destroy', $row) }}" method="POST" data-confirm-message="Kategori {{ $row->name }} akan dihapus.">@csrf @method('DELETE')<button class="table-action table-danger">Hapus</button></form></td></tr>
        @elseif($type === 'products')
            <tr><td>{{ $row->name }}</td><td>{{ $row->store->name }}</td><td>{{ $row->category->name }}</td><td>Rp{{ number_format($row->price, 0, ',', '.') }}</td><td>{{ $row->stock }}</td><td><form action="{{ route('admin.products.destroy', $row) }}" method="POST" data-confirm-message="Produk {{ $row->name }} akan dihapus. Produk dengan riwayat pesanan tidak dapat dihapus.">@csrf @method('DELETE')<button class="table-action table-danger">Hapus</button></form></td></tr>
        @elseif($type === 'stores')
            <tr><td>{{ $row->name }}</td><td>{{ $row->owner_name }}<small class="d-block text-muted">{{ $row->user->email }}</small></td><td>{{ $row->district }}</td><td>{{ $row->products_count }}</td><td><a href="{{ route('admin.stores.edit', $row) }}" class="table-action">Edit toko</a><form action="{{ route('admin.stores.destroy', $row) }}" method="POST" data-confirm-message="Toko {{ $row->name }} beserta produknya akan dihapus. Toko yang memiliki riwayat pesanan tidak dapat dihapus.">@csrf @method('DELETE')<button class="table-action table-danger">Hapus toko</button></form></td></tr>
        @elseif($type === 'shipping-rates')
            <tr><td>{{ $row->district }}</td><td><form action="{{ route('admin.shipping-rates.update', $row) }}" method="POST" class="admin-inline-form">@csrf @method('PATCH')<label class="visually-hidden" for="shipping-rate-{{ $row->id }}">Tarif untuk {{ $row->district }}</label><input id="shipping-rate-{{ $row->id }}" type="number" name="cost" min="0" max="1000000000" step="1" value="{{ $row->cost }}" required><button class="table-action">Simpan</button></form></td></tr>
        @elseif($type === 'orders')
            <tr><td><a href="{{ route('orders.show', $row) }}">{{ $row->order_number }}</a></td><td>{{ $row->user->name }}</td><td>Rp{{ number_format($row->total, 0, ',', '.') }}</td><td colspan="3"><form action="{{ route('admin.orders.update', $row) }}" method="POST" class="admin-inline-form">@csrf @method('PATCH')<select name="status">@foreach($row->available_statuses as $status)<option value="{{ $status }}" @selected($row->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select><select name="payment_status">@foreach(['pending', 'paid', 'failed'] as $status)<option value="{{ $status }}" @selected($row->payment?->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select><button class="table-action">Perbarui</button></form></td></tr>
        @else
            <tr><td>{{ $row->comment ?: '—' }}</td><td>{{ $row->user->name }}</td><td>{{ $row->product->name }}</td><td>{{ $row->rating }} / 5</td><td>{{ $row->created_at->format('d M Y') }}</td><td><form action="{{ route('admin.reviews.destroy', $row) }}" method="POST" data-confirm-message="Ulasan ini akan dihapus.">@csrf @method('DELETE')<button class="table-action table-danger">Hapus</button></form></td></tr>
        @endif
    @empty<tr><td colspan="6" class="text-center py-5">Belum ada data {{ strtolower($title) }}.</td></tr>@endforelse
    </tbody></table></div>
    <div class="mt-4">{{ $rows->links() }}</div>
</main></div>
</div></section>
@endsection
