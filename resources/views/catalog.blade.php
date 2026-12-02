@extends('layouts.public')

@section('title', 'Katalog Game - DYNOVA')

@section('content')
    <section class="catalog-head">
        <span class="eyebrow">DYNOVA / KATALOG GAME</span>
        <h1 class="page-title">Jelajahi Game</h1>
        <p class="page-lead">Temukan dunia baru dari koleksi game 3D orisinal tim kami.</p>
    </section>

    <form method="GET" action="{{ route('catalog') }}" class="catalog-filters">
        <label>
            <span class="sr">Cari game</span>
            <input class="field-box" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul game..." maxlength="100">
        </label>
        <label>
            <span class="sr">Kategori</span>
            <select class="field-box" name="category" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) ($filters['category'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label>
            <span class="sr">Status</span>
            <select class="field-box" name="status" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="available" @selected(($filters['status'] ?? '') === 'available')>Tersedia</option>
                <option value="coming_soon" @selected(($filters['status'] ?? '') === 'coming_soon')>Segera Hadir</option>
            </select>
        </label>
        <noscript><button class="btn btn-primary" type="submit">Terapkan</button></noscript>
    </form>

    <div class="catalog-meta">
        <span>{{ $games->total() }} game ditemukan</span>
        @if (filled($filters['q'] ?? null) || filled($filters['category'] ?? null) || filled($filters['status'] ?? null))
            <a href="{{ route('catalog') }}">Reset filter</a>
        @else
            <strong>Koleksi DYNOVA</strong>
        @endif
    </div>

    @if ($games->isNotEmpty())
        <div class="game-grid">
            @foreach ($games as $game)
                @include('partials.game-card', ['game' => $game])
            @endforeach
        </div>
        <div class="catalog-pagination">
            {{ $games->links() }}
        </div>
    @else
        <div class="empty-state">
            <h3>Tidak ada game yang cocok</h3>
            <p>Coba ubah kata pencarian atau pilihan filter Anda.</p>
            <a href="{{ route('catalog') }}">Hapus semua filter</a>
        </div>
    @endif
@endsection
