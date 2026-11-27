@php $cartCount = \App\Support\Cart::count(); @endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rumah Aroma') | Rumah Aroma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,500;6..96,700&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <div class="wrap">
        <a class="logo" href="{{ route('shop.index') }}">Rumah Aroma</a>
        <nav class="nav" aria-label="Menu utama">
            <a class="nav-link {{ request()->routeIs('shop.*') ? 'active' : '' }}" href="{{ route('shop.index') }}">Katalog</a>

            <a class="icon-btn {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}" title="Keranjang" aria-label="Keranjang, {{ $cartCount }} item">
                @include('partials.icon', ['name' => 'cart'])
                @if ($cartCount > 0)<span class="dot-count">{{ $cartCount }}</span>@endif
            </a>

            @auth
                <a class="icon-btn {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}" title="Pesanan saya" aria-label="Pesanan saya">
                    @include('partials.icon', ['name' => 'package'])
                </a>
                @if (auth()->user()->isAdmin())
                    <a class="icon-btn {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" title="Admin" aria-label="Halaman admin">
                        @include('partials.icon', ['name' => 'shield'])
                    </a>
                @endif
                <span class="who">{{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="icon-btn" type="submit" title="Keluar" aria-label="Keluar">
                        @include('partials.icon', ['name' => 'log-out'])
                    </button>
                </form>
            @else
                <a class="icon-btn" href="{{ route('login') }}" title="Masuk" aria-label="Masuk">
                    @include('partials.icon', ['name' => 'log-in'])
                </a>
                <a class="icon-btn solid" href="{{ route('register') }}" title="Daftar" aria-label="Daftar akun baru">
                    @include('partials.icon', ['name' => 'user-plus'])
                </a>
            @endauth
        </nav>
    </div>
</header>

<main>
    <div class="wrap">
        @if ($errors->any())
            <div class="flash err" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</main>

@if (session('status'))
    <div class="toast" role="status">{{ session('status') }}</div>
@endif

<footer class="site-footer">
    <div class="wrap">
        <strong>Rumah Aroma</strong>
        <span>Proyek tugas Web II (Laravel). Harga dan stok adalah data contoh.</span>
    </div>
</footer>
</body>
</html>
