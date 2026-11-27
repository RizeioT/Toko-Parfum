<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Rumah Aroma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,500;6..96,700&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
{{-- Halaman error sengaja berdiri sendiri (tanpa sesi atau database), supaya tetap tampil
     walaupun error terjadi sebelum sesi dimulai, misalnya pada URL yang tidak ada. --}}
<header class="site-header">
    <div class="wrap">
        <a class="logo" href="{{ route('shop.index') }}">Rumah Aroma</a>
    </div>
</header>

<main>
    <div class="wrap">
        <section class="error-page">
            <div class="big-vial" aria-hidden="true">
                <span class="cap"></span>
                <span class="glass">
                    <span class="liquid" style="--h: @yield('level', '0%')"></span>
                    @yield('art')
                </span>
            </div>
            <div class="error-copy">
                <p class="error-code">@yield('code')</p>
                <h1>@yield('heading')</h1>
                <p class="error-message">@yield('message')</p>
                <div class="actions">
                    <a class="btn" href="{{ route('shop.index') }}">Kembali ke katalog</a>
                    <button class="btn ghost" type="button" onclick="history.back()">Halaman sebelumnya</button>
                </div>
            </div>
        </section>
    </div>
</main>

<footer class="site-footer">
    <div class="wrap">
        <strong>Rumah Aroma</strong>
        <span>Proyek tugas Web II (Laravel). Harga dan stok adalah data contoh.</span>
    </div>
</footer>
</body>
</html>
