@extends('layouts.app')
@section('title', 'Lupa Kata Sandi')
@section('content')
<section class="section-space"><div class="container narrow-container"><div class="checkout-card">
    <span class="section-kicker">Pemulihan akun</span><h1>Lupa Kata Sandi?</h1>
    <p class="text-muted">Masukkan email akunmu. Jika terdaftar, kami akan mengirim tautan untuk mengatur ulang kata sandi.</p>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <form action="{{ route('password.email') }}" method="POST" class="form-stack mt-4">@csrf
        <label class="field-label">Email<input class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">@error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror</label>
        <button class="btn btn-gold btn-lg">Kirim Tautan Reset</button>
    </form>
    <a class="text-link mt-3 d-inline-flex" href="{{ route('login') }}">Kembali ke halaman masuk</a>
</div></div></section>
@endsection
