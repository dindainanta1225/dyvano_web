<article class="mini-card">
    <a href="{{ route('games.show', $game->slug) }}">
        <img src="{{ $game->cover_url }}" alt="Cover {{ $game->title }}" onerror="this.onerror=null;this.src='{{ asset('images/demo-placeholder.svg') }}';">
    </a>
    <span class="badge {{ $game->status }}">{{ $game->status_label }}</span>
    <h3>{{ $game->title }}</h3>
    <a class="btn {{ $game->status === 'available' ? '' : 'soon' }}" href="{{ route('games.show', $game->slug) }}">Lihat Detail</a>
</article>
