<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DYNOVA')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.navbar')

    <main class="page">
        @if (session('success'))
            <div class="alert success" style="margin-top:24px">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
