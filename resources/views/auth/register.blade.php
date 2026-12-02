@extends('layouts.auth')

@section('title', 'Daftar - DYNOVA')

@section('content')
    <div class="auth-wrap" style="padding-top:38px">
        <section class="auth-card">
            <div class="auth-brand">
                <img src="{{ asset('images/dynova-logo.png') }}" alt="">
                <img src="{{ asset('images/dynova-name.png') }}" alt="DYNOVA">
            </div>
            <h1>Buat akun DYNOVA</h1>
            <p class="sub">Mulai jelajahi dunia game bersama kami.</p>

            <form method="POST" action="{{ route('register.store') }}" class="auth-form">
                @csrf

                <div class="form-field">
                    <label for="name">Nama</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" autocomplete="name" required autofocus>
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="Buat kata sandi" autocomplete="new-password" required>
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">Register</button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        </section>
    </div>
@endsection
