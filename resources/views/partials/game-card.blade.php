<article class="game-card">
    <a class="cover" href="{{ route('games.show', $game->slug) }}">
        <img src="{{ $game->cover_url }}" alt="Cover {{ $game->title }}" onerror="this.onerror=null;this.src='{{ asset('images/demo-placeholder.svg') }}';">
    </a>
    <div class="game-card-body">
        <h3>{{ $game->title }}</h3>
        <span class="game-category">{{ $game->category->name }}</span>
        <span class="badge {{ $game->status }}">{{ $game->status_label }}</span>
        <a class="btn" href="{{ route('games.show', $game->slug) }}">Lihat Detail</a>
    </div>
</article>
