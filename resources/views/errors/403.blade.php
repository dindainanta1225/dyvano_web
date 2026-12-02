@extends('layouts.public')

@section('title', 'Akses Ditolak - DYNOVA')

@section('content')
    <section class="catalog-head">
        <span class="eyebrow">403 · AREA TERBATAS</span>
        <h1 class="page-title">Akses ditolak</h1>
        <p class="page-lead">Akun Anda tidak memiliki izin untuk membuka halaman ini.</p>
        <div style="margin-top:32px"><a class="btn btn-primary" href="{{ route('home') }}">Kembali ke Beranda</a></div>
    </section>
@endsection
