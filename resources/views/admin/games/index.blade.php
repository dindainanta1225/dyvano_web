@extends('layouts.admin')

@section('title', 'Kelola Game - DYNOVA')

@section('content')
    <div class="admin-heading">
        <div>
            <h1>Kelola Game</h1>
            <p>Kelola informasi, media, dan status rilis game tim.</p>
        </div>
        <div><a class="btn btn-primary" href="{{ route('admin.games.create') }}">+ Tambah Game</a></div>
    </div>

    <form method="GET" action="{{ route('admin.games.index') }}" class="admin-search">
        <input class="field-box" type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Cari judul game...">
        <span>{{ $games->total() }} game milik tim DYNOVA</span>
    </form>

    <section class="card panel" style="margin-top:36px">
        <h2>Daftar Game</h2>
        @if ($games->isNotEmpty())
            <table class="table lg" style="margin-top:32px">
                <thead><tr><th style="width:88px">Cover</th><th style="width:268px">Judul game</th><th style="width:270px">Kategori</th><th style="width:214px">Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($games as $game)
                    <tr>
                        <td><div class="cell-game"><img src="{{ $game->cover_url }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/demo-placeholder.svg') }}';"></div></td>
                        <td><div class="cell-game"><div><strong>{{ $game->title }}</strong><small>Tim DYNOVA</small></div></div></td>
                        <td>{{ $game->category->name }}</td>
                        <td><span class="badge {{ $game->status }}">{{ $game->status_label }}</span></td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-sm" href="{{ route('admin.games.edit', $game) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.games.destroy', $game) }}" onsubmit="return confirm('Hapus game ini? File gambar yang tidak digunakan juga akan dihapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <p class="table-foot">Menampilkan {{ $games->firstItem() }}–{{ $games->lastItem() }} dari {{ $games->total() }} game</p>
            <div style="margin-top:16px">{{ $games->links() }}</div>
        @else
            <p class="panel-sub" style="margin-top:28px">Game tidak ditemukan. Ubah pencarian atau tambahkan game baru.</p>
        @endif
    </section>
@endsection
