@extends('layouts.public')

@section('title', $game->title.' - DYNOVA')

@section('content')
    @php
        $sentences = preg_split('/(?<=[.!?])\s+/', trim($game->description), 2);
        $tagline = count($sentences) > 1 ? $sentences[0] : null;
        $body = count($sentences) > 1 ? $sentences[1] : $game->description;
        $isAvailable = $game->status === 'available';
    @endphp

    <p class="breadcrumb"><a href="{{ route('catalog') }}">Katalog Game</a>   /   {{ $game->title }}</p>

    <section class="detail">
        <div class="detail-cover">
            <img src="{{ $game->cover_url }}" alt="Cover {{ $game->title }}" onerror="this.onerror=null;this.src='{{ asset('images/demo-placeholder.svg') }}';">
        </div>
        <div class="detail-info">
            <span class="eyebrow">{{ strtoupper($game->category->name) }}</span>
            <h1>{{ $game->title }}</h1>
            <div><span class="badge badge-lg {{ $game->status }}">{{ $game->status_label }}</span></div>
            @if ($tagline)
                <p class="detail-tagline">{{ $tagline }}</p>
            @endif
            <p class="detail-desc">{{ $body }}</p>

            <dl class="detail-meta">
                <div>
                    <dt>Tanggal rilis</dt>
                    <dd>{{ $game->release_date?->format('d M Y') ?? 'Segera diumumkan' }}</dd>
                </div>
                <div>
                    <dt>Status game</dt>
                    <dd>{{ $isAvailable ? 'Sudah dirilis' : 'Dalam pengembangan' }}</dd>
                </div>
            </dl>

            <div class="detail-cta">
                @if ($isAvailable && $game->itch_url)
                    <a class="btn btn-primary" href="{{ $game->itch_url }}" target="_blank" rel="noopener noreferrer">Buka itch.io</a>
                @else
                    <span class="btn btn-soon">Coming Soon</span>
                    <p>Belum tersedia untuk dimainkan.</p>
                @endif
            </div>
        </div>
    </section>

    @if ($game->images->isNotEmpty())
        <section class="gallery">
            <h2>Screenshot &amp; Preview</h2>
            <p>Cuplikan visual {{ $game->title }} · Tampilan akhir dapat berubah.</p>
            <div class="gallery-grid">
                @foreach ($game->images as $image)
                    <figure>
                        <img src="{{ $image->url }}" alt="{{ $image->caption ?: 'Screenshot '.$game->title }}" onerror="this.onerror=null;this.src='{{ asset('images/demo-placeholder.svg') }}';">
                        @if ($image->caption)
                            <figcaption>{{ $image->caption }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    @unless ($isAvailable)
        <div class="notice">
            <strong>Petualangan baru sedang disiapkan.</strong>
            <span>Pantau katalog untuk informasi rilis dan tautan bermain.</span>
        </div>
    @endunless
@endsection
