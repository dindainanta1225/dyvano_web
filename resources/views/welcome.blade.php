@extends('layouts.public')

@section('title', 'DYNOVA - Game Release Center')

@section('content')
    @php($showcase = $featuredGames->first() ?? $latestGames->first())
    <section class="home-hero">
        <div>
            <h1>Menampilkan dunia<br>3D generasi baru<br>karya tim kami</h1>
            <p>Jelajahi dan mainkan berbagai game 3D inovatif karya orisinal kelompok kami.</p>
            <div class="home-actions">
                <a class="btn btn-primary" href="{{ route('catalog') }}">Jelajahi Game</a>
                <a class="btn btn-ghost" href="{{ route('about') }}">Tentang Kami</a>
            </div>
        </div>
        <div class="gradient-frame hero-showcase">
            @if ($showcase)
                <img src="{{ $showcase->cover_url }}" alt="{{ $showcase->title }}" onerror="this.onerror=null;this.src='{{ asset('images/demo-placeholder.svg') }}';">
            @endif
        </div>
    </section>

    <div class="home-sections">
        <section>
            <h2>Game Unggulan</h2>
            <div class="gradient-frame featured-frame">
                @if ($featuredGames->isNotEmpty())
                    @php($feature = $featuredGames->first())
                    <a href="{{ route('games.show', $feature->slug) }}" style="position:relative;display:block;height:100%">
                        <img src="{{ $feature->cover_url }}" alt="Cover {{ $feature->title }}" onerror="this.onerror=null;this.src='{{ asset('images/demo-placeholder.svg') }}';">
                        <span style="position:absolute;left:0;right:0;bottom:0;padding:18px 24px;background:linear-gradient(transparent,rgba(11,11,22,.9))">
                            <span style="display:block;color:#a5a6f6;font-size:14px;font-weight:800">{{ $feature->category->name }}</span>
                            <span style="display:block;font-size:24px;font-weight:800">{{ $feature->title }}</span>
                        </span>
                    </a>
                @endif
            </div>
        </section>

        <section>
            <h2>Game Terbaru</h2>
            @if ($latestGames->isNotEmpty())
                <div class="card new-panel">
                    <div class="new-games">
                        @foreach ($latestGames->take(4) as $game)
                            @include('partials.mini-card', ['game' => $game])
                        @endforeach
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <h3>Belum ada game</h3>
                    <p>Game DYNOVA akan ditampilkan di sini setelah tersedia.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
