<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#061d30">
    <title>Portal Aqua Motion — Cikampek Swimming Club</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="error-page min-h-screen font-sans antialiased">
    <main class="error-card">
        <a href="{{ route('landing') }}" class="error-brand">
            <img src="{{ asset('images/logocsc.png') }}" alt="">
            <span><strong>Cikampek Swimming Club</strong><small>Aqua Motion</small></span>
        </a>
        <div class="error-mark" aria-hidden="true"><span></span><span></span><span></span></div>
        <p class="error-kicker">PORTAL ANGGOTA</p>
        <h1>Hai, {{ auth()->user()->name }}.</h1>
        <p class="error-message">Akun ini belum memiliki halaman portal yang terhubung. Hubungi pengelola CSC agar akses akunmu bisa diperiksa.</p>
        <div class="error-actions">
            @if(auth()->user()->hasRole('coach'))
                <a class="error-primary" href="{{ route('coach.dashboard') }}">Buka portal coach <span aria-hidden="true">↗</span></a>
            @elseif(auth()->user()->hasRole('member'))
                <a class="error-primary" href="{{ route('member.dashboard') }}">Buka portal member <span aria-hidden="true">↗</span></a>
            @else
                <a class="error-primary" href="{{ route('landing') }}">Kembali ke beranda <span aria-hidden="true">↗</span></a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="error-secondary" type="submit">Keluar</button>
            </form>
        </div>
        <footer>© {{ date('Y') }} Cikampek Swimming Club</footer>
    </main>
</body>
</html>
