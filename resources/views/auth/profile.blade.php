@extends('layouts.auth')

@section('title', 'Profil Saya - DYNOVA')

@section('content')
    <section class="profile-head">
        <span class="eyebrow">AKUN DYNOVA</span>
        <h1>Profil Saya</h1>
        <p>Informasi pribadi dan akunmu dalam satu tempat.</p>
    </section>

    <div class="profile-grid">
        <section class="card profile-card">
            <h2>Informasi Profil</h2>
            <p class="hint">Data yang terhubung dengan akun DYNOVA.</p>
            <p class="label" style="margin-top:44px">Nama lengkap</p>
            <p class="value">{{ $user->name }}</p>
            <hr>
            <p class="label" style="margin-top:0">Email</p>
            <p class="value">{{ $user->email }}</p>
        </section>

        <section class="card profile-card">
            <h2>Informasi Akun</h2>
            <dl class="profile-rows" style="margin-top:32px">
                <div><dt>Jenis akun</dt><dd>{{ $user->role === 'admin' ? 'Admin' : 'Pengguna' }}</dd></div>
                <div><dt>Status akun</dt><dd class="ok">Aktif</dd></div>
                <div><dt>Bergabung sejak</dt><dd>{{ $user->created_at?->locale('id')->translatedFormat('d F Y') }}</dd></div>
            </dl>
            <hr>
            <form method="POST" action="{{ route('logout') }}" class="logout-row">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
                <span>Keluar dari akun DYNOVA.</span>
            </form>
        </section>
    </div>
@endsection
