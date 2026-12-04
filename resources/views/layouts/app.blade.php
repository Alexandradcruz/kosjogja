<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KosJogja — Info Kos Yogyakarta')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <header class="top wrap">
        <a class="brand" href="{{ route('kos.index') }}">
            Kos<span>Jogja</span>
            <small>INFO KOS YOGYAKARTA</small>
        </a>

        <nav class="nav">
            @auth
                <a class="link" href="{{ route('admin.kos.index') }}">Dashboard</a>
                <form class="inline-form" method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-soft">Keluar</button>
                </form>
            @else
                <a class="link" href="{{ route('admin.login') }}">Login admin →</a>
            @endauth
        </nav>
    </header>

    <main class="wrap">
        @yield('content')
    </main>

    <footer class="footer wrap">
        KosJogja · Informasi kos di Yogyakarta. Konfirmasi ketersediaan langsung kepada pemilik.
    </footer>
</body>
</html>