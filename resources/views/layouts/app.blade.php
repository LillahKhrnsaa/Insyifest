<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#061d30">
    <meta name="description" content="@yield('description', 'Cikampek Swimming Club — bertumbuh melalui proses latihan renang yang terarah dan suportif.')">
    <title>@yield('title', 'Aqua Motion — Cikampek Swimming Club')</title>
    <link rel="preload" as="image" href="{{ asset('images/bgcsc.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-[#f3fbfc] font-sans text-[#09283b] antialiased">
    @include('components.demo-badge')

    <header x-data="{ open: false, scrolled: false }"
        @scroll.window.passive="scrolled = window.scrollY > 24"
        class="fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-5 sm:pt-4">
        <nav class="nav-glass mx-auto max-w-7xl rounded-2xl border px-3 sm:rounded-[1.35rem] sm:px-5"
            :class="scrolled ? 'nav-glass--scrolled' : ''"
            aria-label="Navigasi utama">
            <div class="flex h-[4.25rem] items-center justify-between gap-4 sm:h-[4.75rem]">
                <a href="{{ route('landing') }}" class="flex min-w-0 items-center gap-3" aria-label="Cikampek Swimming Club, beranda">
                    <img src="{{ asset('images/logocsc.png') }}" alt="" class="h-10 w-10 object-contain sm:h-11 sm:w-11">
                    <span class="min-w-0"><strong class="block truncate text-sm font-black leading-tight tracking-tight text-[#09283b] sm:text-base">Cikampek Swimming Club</strong><small class="mt-0.5 block text-[9px] font-bold uppercase tracking-[0.18em] text-[#0b98ac] sm:text-[10px]">Aqua Motion</small></span>
                </a>

                <div class="hidden items-center gap-1 lg:flex">
                    <a href="{{ route('landing') }}#program" class="nav-link">Tentang</a>
                    <a href="{{ route('landing') }}#jadwal" class="nav-link">Jadwal</a>
                    <a href="{{ route('landing') }}#paket" class="nav-link">Program</a>
                    <a href="{{ route('landing') }}#pelatih" class="nav-link">Pelatih</a>
                    <a href="{{ route('landing') }}#galeri" class="nav-link">Galeri</a>
                    <a href="{{ route('landing') }}#berita" class="nav-link">Berita</a>
                </div>

                <div class="hidden shrink-0 items-center gap-2 sm:flex">
                    <a href="{{ route('login') }}" class="nav-login">Masuk</a>
                    <a href="{{ route('member.register.create') }}" class="nav-cta">Gabung CSC <span aria-hidden="true">↗</span></a>
                </div>

                <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-menu" aria-label="Buka menu navigasi" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200/70 bg-white/70 text-[#09283b] transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-[#00bbd0] sm:hidden">
                    <svg x-show="!open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    <svg x-show="open" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
            </div>

            <div id="mobile-menu" x-show="open" x-cloak x-transition.opacity.duration.150ms class="border-t border-slate-200/70 pb-4 pt-2 sm:hidden">
                <div class="grid gap-1">
                    <a href="{{ route('landing') }}#program" @click="open = false" class="mobile-nav-link">Tentang</a>
                    <a href="{{ route('landing') }}#jadwal" @click="open = false" class="mobile-nav-link">Jadwal latihan</a>
                    <a href="{{ route('landing') }}#paket" @click="open = false" class="mobile-nav-link">Program</a>
                    <a href="{{ route('landing') }}#pelatih" @click="open = false" class="mobile-nav-link">Pelatih</a>
                    <a href="{{ route('landing') }}#galeri" @click="open = false" class="mobile-nav-link">Galeri</a>
                    <a href="{{ route('landing') }}#berita" @click="open = false" class="mobile-nav-link">Berita</a>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2 border-t border-slate-200/70 pt-3">
                    <a href="{{ route('login') }}" class="nav-login justify-center">Masuk</a>
                    <a href="{{ route('member.register.create') }}" class="nav-cta justify-center">Gabung CSC</a>
                </div>
            </div>
        </nav>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    <footer class="bg-[#041522] text-white">
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8 sm:py-16 lg:px-12">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-[1.25fr_.75fr_1fr]">
                <div class="max-w-sm">
                    <a href="{{ route('landing') }}" class="inline-flex items-center gap-3">
                        <img src="{{ asset('images/logocsc.png') }}" alt="" class="h-12 w-12 object-contain">
                        <span><strong class="block text-sm font-black">Cikampek Swimming Club</strong><small class="mt-1 block text-[10px] font-bold uppercase tracking-[0.2em] text-[#70e4dd]">Aqua Motion</small></span>
                    </a>
                    <p class="mt-5 text-sm leading-7 text-blue-100/60">Bertumbuh melalui proses latihan. Melaju sebagai komunitas.</p>
                </div>

                <div>
                    <h2 class="text-xs font-bold uppercase tracking-[0.2em] text-white/45">Jelajahi</h2>
                    <ul class="mt-4 space-y-3 text-sm text-blue-100/75">
                        <li><a class="footer-link" href="{{ route('landing') }}#program">Tentang CSC</a></li>
                        <li><a class="footer-link" href="{{ route('landing') }}#jadwal">Jadwal latihan</a></li>
                        <li><a class="footer-link" href="{{ route('landing') }}#paket">Program</a></li>
                        <li><a class="footer-link" href="{{ route('landing') }}#pelatih">Pelatih</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-xs font-bold uppercase tracking-[0.2em] text-white/45">Kunjungi & hubungi</h2>
                    <p class="mt-4 max-w-sm text-sm leading-7 text-blue-100/75">C4, Jl. Mashudi No. 30, Pucung, Kecamatan Kotabaru, Karawang, Jawa Barat 41374</p>
                    <a href="tel:+6285894961449" class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-[#70e4dd] transition hover:text-white">+62 858-9496-1449 <span aria-hidden="true">↗</span></a>
                </div>
            </div>

            <div class="mt-12 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-blue-100/45 sm:flex-row sm:items-center sm:justify-between">
                <p>© {{ date('Y') }} Cikampek Swimming Club. All rights reserved.</p>
                <a href="{{ route('login') }}" class="footer-link">Portal anggota</a>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
