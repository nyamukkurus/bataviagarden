<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BataviaGarden menyediakan rental tanaman hias, dekorasi, dan penataan hijau untuk rumah, kantor, dan acara.">
    <title>@yield('title', 'BataviaGarden')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7faf6] text-[#203129] antialiased">
    <header class="navbar sticky top-0 z-50 border-b border-emerald-900/10 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a class="brand text-xl font-bold text-emerald-950" href="{{ route('beranda') }}">BataviaGarden</a>
            <button class="menu-toggle rounded-lg p-2 text-2xl text-emerald-950 lg:hidden" type="button" aria-label="Buka navigasi" aria-expanded="false">☰</button>
            <nav class="desktop-nav hidden lg:block" aria-label="Navigasi utama">
                <ul class="nav-links flex items-center gap-1">
                    <li><a class="@if(request()->routeIs('beranda')) active @endif" href="{{ route('beranda') }}">Beranda</a></li>
                    <li><a class="@if(request()->routeIs('produk.*')) active @endif" href="{{ route('produk.index') }}">Produk</a></li>
                    <li><a class="@if(request()->routeIs('keranjang.*')) active @endif" href="{{ route('keranjang.index') }}">Keranjang <span class="cart-badge">{{ collect(session('keranjang', []))->sum('jumlah') }}</span></a></li>
                    <li><a class="@if(request()->routeIs('checkout.*') || request()->routeIs('terima-kasih')) active @endif" href="{{ route('checkout.index') }}">Checkout</a></li>
                </ul>
            </nav>
        </div>
        <nav class="mobile-nav hidden border-t border-emerald-900/10 bg-white px-4 py-3 lg:hidden" aria-label="Navigasi mobile">
            <ul class="nav-links grid gap-1">
                <li><a class="@if(request()->routeIs('beranda')) active @endif" href="{{ route('beranda') }}">Beranda</a></li>
                <li><a class="@if(request()->routeIs('produk.*')) active @endif" href="{{ route('produk.index') }}">Produk</a></li>
                <li><a class="@if(request()->routeIs('keranjang.*')) active @endif" href="{{ route('keranjang.index') }}">Keranjang <span class="cart-badge">{{ collect(session('keranjang', []))->sum('jumlah') }}</span></a></li>
                <li><a class="@if(request()->routeIs('checkout.*') || request()->routeIs('terima-kasih')) active @endif" href="{{ route('checkout.index') }}">Checkout</a></li>
            </ul>
        </nav>
    </header>
    <main>@yield('content')</main>
    <footer class="bg-emerald-950 px-4 py-6 text-center text-emerald-100"><p>© 2026 BataviaGarden. Semua Hak Dilindungi.</p></footer>
    <div id="toast" class="toast" role="status" aria-live="polite"></div>
    @if(session('success'))<div id="flash-success" data-message="{{ session('success') }}" hidden></div>@endif
    @if(session('error'))<div id="flash-error" data-message="{{ session('error') }}" hidden></div>@endif
</body>
</html>
