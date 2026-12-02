<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin DYNOVA')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-page">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}" aria-label="DYNOVA Admin">
            <img src="{{ asset('images/dynova-logo.png') }}" alt="">
            <img src="{{ asset('images/dynova-name.png') }}" alt="DYNOVA">
        </a>
        <p class="admin-label">PANEL ADMIN</p>
        <nav class="admin-nav" aria-label="Navigasi admin">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="{{ request()->routeIs('admin.games.*') ? 'active' : '' }}" href="{{ route('admin.games.index') }}">Kelola Game</a>
            <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Kelola Kategori</a>
            <a class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">Laporan</a>
        </nav>
        <div class="admin-sidebar-bottom">
            <hr>
            <strong>{{ auth()->user()->name }}</strong>
            <small>Administrator</small>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="admin-content">
        <header class="admin-topbar">
            <span>DYNOVA  /  Admin</span>
            <strong>{{ auth()->user()->name }}</strong>
        </header>
        <main class="admin-main">
            @if (session('success'))
                <div class="alert success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert error" role="alert">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
