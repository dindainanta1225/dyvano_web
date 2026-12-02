@extends('layouts.auth')

@section('title', 'Masuk - DYNOVA')

@section('content')
    <div class="auth-wrap">
        <section class="auth-card">
            <div class="auth-brand">
                <img src="{{ asset('images/dynova-logo.png') }}" alt="">
                <img src="{{ asset('images/dynova-name.png') }}" alt="DYNOVA">
            </div>
            <h1>Selamat datang kembali</h1>
            <p class="sub">Masuk untuk melanjutkan pengalamanmu.</p>

            <form method="POST" action="{{ route('login.store') }}" class="auth-form">
                @csrf

                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-lg">Login</button>
            </form>

            <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
        </section>
    </div>
@endsection
