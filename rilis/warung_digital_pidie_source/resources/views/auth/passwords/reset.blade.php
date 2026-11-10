@extends('layouts.app')
@section('title', 'Atur Ulang Kata Sandi')
@section('content')
<section class="section-space"><div class="container narrow-container"><div class="checkout-card">
    <span class="section-kicker">Pemulihan akun</span><h1>Atur Ulang Kata Sandi</h1>
    <form action="{{ route('password.update') }}" method="POST" class="form-stack mt-4">@csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label class="field-label">Email<input class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">@error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror</label>
        <label class="field-label">Kata sandi baru<input class="form-control @error('password') is-invalid @enderror" type="password" name="password" required minlength="8" autocomplete="new-password">@error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror</label>
        <label class="field-label">Konfirmasi kata sandi<input class="form-control" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></label>
        <button class="btn btn-gold btn-lg">Simpan Kata Sandi Baru</button>
    </form>
</div></div></section>
@endsection
