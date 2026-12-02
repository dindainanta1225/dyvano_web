@extends('layouts.admin')

@section('title', 'Dashboard Admin - DYNOVA')

@section('content')
    @php($upcoming = $latestGames->firstWhere('status', 'coming_soon'))
    <div class="admin-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Ringkasan pengelolaan game karya tim DYNOVA.</p>
        </div>
    </div>

    <section class="admin-stats" aria-label="Statistik game">
        <article class="card stat-card"><span>Total Game</span><strong>{{ $totalGames }}</strong><small>Karya orisinal tim</small></article>
        <article class="card stat-card iris"><span>Total Kategori</span><strong>{{ $totalCategories }}</strong><small>Kategori aktif</small></article>
        <article class="card stat-card ok"><span>Game Tersedia</span><strong>{{ $availableGames }}</strong><small>Siap dimainkan</small></article>
        <article class="card stat-card soon"><span>Coming Soon</span><strong>{{ $comingSoonGames }}</strong><small>Dalam pengembangan</small></article>
    </section>

    <section class="card panel">
        <h2>Game Terbaru</h2>
        <p class="panel-sub">Koleksi game tim DYNOVA</p>
        @if ($latestGames->isNotEmpty())
            <table class="table">
                <thead><tr><th style="width:424px">Game</th><th style="width:376px">Kategori</th><th>Status</th></tr></thead>
                <tbody>
                @foreach ($latestGames as $game)
                    <tr>
                        <td>
                            <div class="cell-game">
                                <img src="{{ $game->cover_url }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/demo-placeholder.svg') }}';">
                                <div><strong>{{ $game->title }}</strong><small>Tim DYNOVA</small></div>
                            </div>
                        </td>
                        <td style="font-size:15px">{{ $game->category->name }}</td>
                        <td><span class="badge {{ $game->status }}">{{ $game->status_label }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p class="panel-sub" style="margin-top:28px">Belum ada data game. Tambahkan game pertama untuk memulai.</p>
        @endif
    </section>

    <section class="card summary-card">
        <strong>Satu pusat untuk seluruh karya tim.</strong>
        <span>{{ $availableGames }} game sudah tersedia.@if ($upcoming) {{ $upcoming->title }} sedang disiapkan untuk rilis berikutnya.@endif</span>
    </section>
@endsection
