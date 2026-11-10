@extends('layouts.app')
@section('title', 'Pesanan '.$order->order_number)
@section('content')
@php
    $statusLabels = [
        'pending' => 'Menunggu pembayaran',
        'processing' => 'Diproses',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
    $paymentStatusLabels = ['pending' => 'Menunggu konfirmasi', 'paid' => 'Dibayar', 'failed' => 'Gagal'];
@endphp
<section class="section-space">
    <div class="container narrow-container">
        <a class="text-link mb-4 d-inline-flex" href="{{ route('orders.index') }}"><i class="bi bi-arrow-left"></i> Semua pesanan</a>
        <div class="checkout-card">
            <div class="order-confirm">
                <span class="confirm-icon"><i class="bi bi-box-seam"></i></span>
                <span class="section-kicker">Status pesanan</span>
                <h1>{{ auth()->user()->role === 'seller' ? 'Rincian pengiriman' : 'Rincian pesanan' }}</h1>
                <p>Nomor pesanan <b>{{ $order->order_number }}</b></p>
                <span class="status-pill status-{{ $order->status }}">{{ $statusLabels[$order->status] ?? ucfirst($order->status) }}</span>
            </div>
            <hr>
            <h2>{{ auth()->user()->role === 'seller' ? 'Produk dari toko Anda' : 'Rincian produk' }}</h2>
            @if(auth()->user()->role === 'seller' && $order->status === 'pending')
                <div class="seller-order-notice">
                    <i class="bi bi-bell-fill"></i>
                    <span><b>Pesanan baru menunggu tindakan Anda</b><small>Periksa produk dan alamat penerima, lalu pilih “Mulai diproses” untuk menerima pesanan.</small></span>
                </div>
            @endif
            @foreach($order->items as $item)
                <div class="summary-row py-2">
                    <span>
                        {{ $item->product_name }} × {{ $item->quantity }}
                        <small class="d-block text-muted">{{ $item->product?->store?->name ?? 'Toko UMKM' }} · {{ $statusLabels[$item->status] ?? ucfirst($item->status) }}</small>
                        @if(auth()->user()->role === 'buyer' && $item->courier_name)
                            <span class="shipping-details">
                                <b><i class="bi bi-truck"></i> {{ $item->courier_name }}</b>
                                @if($item->tracking_number)<span>Resi/kontak: {{ $item->tracking_number }}</span>@endif
                                @if($item->shipped_at)<span>Dikirim {{ $item->shipped_at->format('d M Y, H:i') }}</span>@endif
                                @if($item->shipping_proof_path)<a href="{{ route('orders.items.shipping-proof', $item) }}" target="_blank" rel="noopener noreferrer">Lihat bukti pengiriman</a>@endif
                            </span>
                        @endif
                    </span>
                    <div class="text-end">
                        <b>Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</b>
                        @if(auth()->user()->role === 'seller' && in_array($item->status, ['pending', 'processing', 'shipped'], true))
                            <form action="{{ route('seller.orders.items.update', $item) }}" method="POST" enctype="multipart/form-data" class="admin-inline-form mt-2 shipping-update-form">
                                @csrf
                                @method('PATCH')
                                @if($item->status === 'pending')
                                    <input type="hidden" name="status" value="processing">
                                    <button class="btn btn-gold seller-order-action"><i class="bi bi-check2-circle"></i> Mulai diproses</button>
                                @elseif($item->status === 'processing')
                                    <label class="shipping-field">Nama kurir/pengantar
                                        <input type="text" name="courier_name" maxlength="120" required placeholder="Contoh: Kurir toko">
                                    </label>
                                    <label class="shipping-field">Nomor resi atau kontak <small>(opsional)</small>
                                        <input type="text" name="tracking_number" maxlength="120" placeholder="Nomor resi/telepon">
                                    </label>
                                    <label class="shipping-field">Foto bukti pengiriman <small>(wajib, maks. 5 MB)</small>
                                        <input type="file" name="shipping_proof" accept="image/*" required>
                                    </label>
                                    <input type="hidden" name="status" value="shipped">
                                    <button class="btn btn-navy seller-order-action"><i class="bi bi-truck"></i> Tandai dikirim</button>
                                @else
                                    <input type="hidden" name="status" value="completed">
                                    <button class="btn btn-navy seller-order-action"><i class="bi bi-check-circle"></i> Tandai selesai</button>
                                @endif
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach

            @if(auth()->user()->role !== 'seller')
                <hr>
                <div class="summary-row"><span>Subtotal</span><b>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</b></div>
                <div class="summary-row"><span>Ongkos kirim</span><b>Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</b></div>
                <div class="summary-row summary-total mt-3"><span>Total</span><b>Rp{{ number_format($order->total, 0, ',', '.') }}</b></div>
            @endif

            <div class="delivery-box mt-4">
                <b><i class="bi bi-geo-alt"></i> Dikirim kepada {{ $order->recipient }}</b>
                <span>{{ $order->shipping_address }}, {{ $order->district }}@if($order->city), {{ $order->city }}@endif @if($order->province), {{ $order->province }}@endif · {{ $order->phone }}</span>
            </div>

            @if(auth()->user()->role === 'buyer')
                <div class="order-actions mt-4">
                    @if($order->status === 'pending' && $order->payment?->status !== 'paid')
                        <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-outline-danger">Batalkan Pesanan</button>
                        </form>
                    @endif
                    @if($order->status === 'shipped')
                        <form action="{{ route('orders.confirm', $order) }}" method="POST" onsubmit="return confirm('Konfirmasi bahwa pesanan sudah diterima?')">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-gold">Pesanan Diterima</button>
                        </form>
                    @endif
                </div>
            @endif

            @if(auth()->user()->role !== 'seller' && $order->payment)
                <div class="payment-disclaimer mt-3">
                    <i class="bi bi-credit-card"></i>
                    {{ str_replace('_', ' ', ucfirst($order->payment->method)) }} · {{ $paymentStatusLabels[$order->payment->status] ?? ucfirst($order->payment->status) }}.
                    Konfirmasi pembayaran dilakukan secara manual.
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
