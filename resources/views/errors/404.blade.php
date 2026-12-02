@extends('layouts.public')

@section('title', 'Halaman Tidak Ditemukan - DYNOVA')

@section('content')
    <section class="catalog-head">
        <span class="eyebrow">404 · TIDAK DITEMUKAN</span>
        <h1 class="page-title">Halaman tidak ditemukan</h1>
        <p class="page-lead">Alamat yang Anda buka tidak tersedia atau game sudah tidak ada.</p>
        <div style="margin-top:32px"><a class="btn btn-primary" href="{{ route('home') }}">Kembali ke Beranda</a></div>
    </section>
@endsection
