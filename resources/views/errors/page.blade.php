<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#061d30">
    <title>{{ $code }} — Aqua Motion | Cikampek Swimming Club</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="error-page min-h-full font-sans antialiased">
    <main class="error-card">
        <a href="{{ route('landing') }}" class="error-brand">
            <img src="{{ asset('images/logocsc.png') }}" alt="">
            <span><strong>Cikampek Swimming Club</strong><small>Aqua Motion</small></span>
        </a>
        <div class="error-code">{{ $code }}</div>
        <div class="error-mark" aria-hidden="true"><span></span><span></span><span></span></div>
        <p class="error-kicker">{{ $eyebrow }}</p>
        <h1>{{ $title }}</h1>
        <p class="error-message">{{ $message }}</p>
        <div class="error-actions">
            <a class="error-primary" href="{{ route('landing') }}">Kembali ke beranda <span aria-hidden="true">↗</span></a>
            @if(Route::has('login'))
                <a class="error-secondary" href="{{ route('login') }}">Masuk ke portal</a>
            @endif
        </div>
        <footer>© {{ date('Y') }} Cikampek Swimming Club</footer>
    </main>
</body>
</html>
