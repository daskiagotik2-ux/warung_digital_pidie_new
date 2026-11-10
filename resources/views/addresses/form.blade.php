@extends('layouts.app')
@section('title', $address->exists ? 'Ubah Alamat' : 'Tambah Alamat')
@section('content')
<section class="section-space account-page">
    <div class="container">
        <div class="account-layout">
            <x-account-navigation active="addresses" />
            <main class="account-content">
                <a class="text-link" href="{{ route('addresses.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali ke alamat</a>
                <div class="checkout-card mt-3">
                    <h1>{{ $address->exists ? 'Ubah Alamat' : 'Tambah Alamat' }}</h1>
                    <form action="{{ $address->exists ? route('addresses.update', $address) : route('addresses.store') }}" method="POST" class="form-stack mt-4">
                        @csrf
                        @if($address->exists) @method('PUT') @endif
                        <label class="field-label">Nama penerima<input class="form-control @error('recipient') is-invalid @enderror" name="recipient" value="{{ old('recipient', $address->recipient) }}" required maxlength="120">@error('recipient')<span class="invalid-feedback">{{ $message }}</span>@enderror</label>
                        <label class="field-label">Nomor telepon<input class="form-control @error('phone') is-invalid @enderror" type="tel" name="phone" value="{{ old('phone', $address->phone) }}" placeholder="081234567890" required maxlength="30">@error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror</label>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="field-label">Provinsi<input class="form-control @error('province') is-invalid @enderror" name="province" value="{{ old('province', $address->province ?: 'Aceh') }}" required maxlength="100">@error('province')<span class="invalid-feedback">{{ $message }}</span>@enderror</label></div>
                            <div class="col-md-6"><label class="field-label">Kabupaten/kota<input class="form-control @error('city') is-invalid @enderror" name="city" value="{{ old('city', $address->city ?: 'Pidie') }}" required maxlength="100">@error('city')<span class="invalid-feedback">{{ $message }}</span>@enderror</label></div>
                        </div>
                        <label class="field-label">Kecamatan<input class="form-control @error('district') is-invalid @enderror" name="district" value="{{ old('district', $address->district) }}" required maxlength="100">@error('district')<span class="invalid-feedback">{{ $message }}</span>@enderror</label>
                        <label class="field-label">Alamat lengkap<textarea class="form-control @error('address') is-invalid @enderror" name="address" rows="3" required maxlength="1000">{{ old('address', $address->address) }}</textarea>@error('address')<span class="invalid-feedback">{{ $message }}</span>@enderror</label>
                        <label class="field-label">Kode pos<input class="form-control @error('postal_code') is-invalid @enderror" name="postal_code" value="{{ old('postal_code', $address->postal_code) }}" maxlength="10">@error('postal_code')<span class="invalid-feedback">{{ $message }}</span>@enderror</label>
                        <label class="form-check"><input class="form-check-input" type="checkbox" name="is_default" value="1" @checked(old('is_default', $address->is_default))><span class="form-check-label">Jadikan alamat utama</span></label>
                        <button class="btn btn-gold btn-lg align-self-start">Simpan Alamat</button>
                    </form>
                </div>
            </main>
        </div>
    </div>
</section>
@endsection
