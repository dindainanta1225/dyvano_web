<header class="site-header">
    <div class="site-nav">
        <a class="brand" href="{{ route('home') }}" aria-label="DYNOVA Beranda">
            <img class="brand-logo" src="{{ asset('images/dynova-logo.png') }}" alt="">
            <img class="brand-name" src="{{ asset('images/dynova-name.png') }}" alt="DYNOVA">
        </a>

        <button class="menu-toggle public-menu-toggle" type="button" aria-expanded="false" aria-controls="public-navigation" aria-label="Buka menu navigasi">
            <span></span><span></span><span></span>
        </button>

        <div class="public-navigation" id="public-navigation">
            <nav class="nav-links" aria-label="Navigasi utama">
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                <a class="{{ request()->routeIs('catalog', 'games.show') ? 'active' : '' }}" href="{{ route('catalog') }}">Katalog Game</a>
                <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a>
                <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a>
            </nav>

            <div class="nav-account">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a class="btn nav-cta" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                    @else
                        <a class="btn nav-cta" href="{{ route('profile') }}">Profil Saya</a>
                    @endif
                @else
                    @if (request()->routeIs('home'))
                        <a class="btn nav-cta outline" style="width:140px" href="{{ route('login') }}">Masuk</a>
                        <a class="btn nav-cta" style="width:140px" href="{{ route('register') }}">Daftar</a>
                    @else
                        <a class="btn nav-cta" href="{{ route('login') }}">Masuk</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</header>
