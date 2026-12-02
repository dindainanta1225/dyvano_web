@extends('layouts.admin')

@section('title', 'Laporan - DYNOVA')

@section('content')
    @php
        $availablePct = $totalGames > 0 ? round($availableGames / $totalGames * 100) : 0;
        $soonPct = $totalGames > 0 ? round($comingSoonGames / $totalGames * 100) : 0;
        $maxCount = max(1, $categoryReports->max('games_count') ?? 1);
    @endphp
    <div class="admin-heading">
        <div>
            <h1>Laporan</h1>
            <p>Ringkasan koleksi dan kesiapan rilis game DYNOVA.</p>
        </div>
    </div>

    <section class="admin-stats" aria-label="Ringkasan laporan">
        <article class="card stat-card"><span>Total Game</span><strong>{{ $totalGames }}</strong><small>Karya orisinal tim</small></article>
        <article class="card stat-card iris"><span>Total Kategori</span><strong>{{ $totalCategories }}</strong><small>Kategori aktif</small></article>
        <article class="card stat-card ok"><span>Game Tersedia</span><strong>{{ $availableGames }}</strong><small>Siap dimainkan</small></article>
        <article class="card stat-card soon"><span>Coming Soon</span><strong>{{ $comingSoonGames }}</strong><small>Dalam pengembangan</small></article>
    </section>

    <div class="report-grid">
        <section class="card panel">
            <h2>Status Game</h2>
            <p class="panel-sub">Persentase dari {{ $totalGames }} game</p>
            <div class="bar-row" style="margin-top:44px">
                <header><strong>Tersedia</strong><span class="ok">{{ $availableGames }} game · {{ $availablePct }}%</span></header>
                <div class="bar-track"><span class="ok" style="width: {{ $availablePct }}%"></span></div>
            </div>
            <div class="bar-row" style="margin-top:50px">
                <header><strong>Coming Soon</strong><span class="soon">{{ $comingSoonGames }} game · {{ $soonPct }}%</span></header>
                <div class="bar-track"><span class="soon" style="width: {{ $soonPct }}%"></span></div>
            </div>
            <p class="report-foot" style="margin-top:48px">{{ $availableGames }} tersedia  /  {{ $comingSoonGames }} dalam pengembangan</p>
        </section>

        <section class="card panel">
            <h2>Game per Kategori</h2>
            <p class="panel-sub">Jumlah game dalam setiap kategori</p>
            @forelse ($categoryReports as $category)
                <div class="cat-row" style="{{ $loop->first ? 'margin-top:32px' : '' }}">
                    <span>{{ $category->name }}</span>
                    <i style="width: {{ round($category->games_count / $maxCount * 190) }}px"></i>
                    <b>{{ $category->games_count }}</b>
                </div>
            @empty
                <p class="report-foot">Belum ada kategori untuk ditampilkan.</p>
            @endforelse
            <p class="report-foot" style="margin-top:36px">Total {{ $totalGames }} game · {{ $totalCategories }} kategori</p>
        </section>
    </div>

    <section class="card panel" style="margin-top:40px">
        <h2>Ringkasan Koleksi</h2>
        <div class="report-summary" style="margin-top:24px">
            <div>
                <strong>{{ $availablePct }}% game siap dimainkan</strong>
                <p>{{ $availableGames }} dari {{ $totalGames }} game telah tersedia di katalog.</p>
            </div>
            <div>
                <strong>{{ $comingSoonGames }} game menunggu rilis</strong>
                @if ($upcomingGame)
                    <p>{{ $upcomingGame->title }} · {{ $upcomingGame->category->name }}</p>
                @endif
            </div>
        </div>
    </section>
@endsection
