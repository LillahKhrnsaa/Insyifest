@extends('layouts.app')

@section('title', 'Aqua Motion — Cikampek Swimming Club')

@section('description', 'Temukan program latihan renang Cikampek Swimming Club untuk anak dan atlet. Bertumbuh dengan pelatih yang mendampingi setiap proses.')

@section('content')
    {{-- Hero --}}
    <section class="relative isolate overflow-hidden bg-[#061d30] text-white">
        <div class="aqua-grid absolute inset-0 opacity-30" aria-hidden="true"></div>
        <div class="aqua-orb aqua-orb--one" aria-hidden="true"></div>
        <div class="aqua-orb aqua-orb--two" aria-hidden="true"></div>

        <div class="relative mx-auto grid min-h-[760px] max-w-7xl items-center gap-12 px-5 pb-20 pt-32 sm:px-8 lg:grid-cols-[0.94fr_1.06fr] lg:px-12 lg:pb-28 lg:pt-36">
            <div class="relative z-10 max-w-2xl">
                <div class="hero-badge mb-7 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.08] px-4 py-2 text-xs font-semibold tracking-wide text-cyan-100 shadow-[inset_0_1px_0_rgba(255,255,255,.18)] backdrop-blur-xl">
                    <span class="h-2 w-2 rounded-full bg-[#70e4dd] shadow-[0_0_14px_#70e4dd]"></span>
                    Cikampek Swimming Club
                </div>
                <p class="hero-kicker mb-4 text-sm font-bold uppercase tracking-[0.26em] text-[#70e4dd]">Aqua Motion · Long Term Athlete Development</p>
                <h1 class="max-w-[12ch] text-5xl font-black leading-[0.98] tracking-[-0.055em] sm:text-6xl lg:text-[5.4rem]">
                    Tumbuh kuat.<br>
                    <span class="bg-gradient-to-r from-[#70e4dd] via-[#27c9dc] to-white bg-clip-text text-transparent">Melaju lebih jauh.</span>
                </h1>
                <p class="mt-7 max-w-xl text-base leading-8 text-blue-100/75 sm:text-lg">
                    Setiap perenang punya perjalanan yang berbeda. Kami mendampingi prosesnya dengan latihan terarah, pelatih yang peduli, dan komunitas yang saling menguatkan.
                </p>

                <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('member.register.create') }}" class="aqua-button aqua-button--primary group">
                        Mulai perjalananmu
                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a href="#program" class="aqua-button aqua-button--glass">Jelajahi program <span aria-hidden="true">↓</span></a>
                </div>

                <div class="mt-12 flex items-center gap-4 border-t border-white/10 pt-6">
                    <div class="flex -space-x-3" aria-hidden="true">
                        @foreach($coaches->take(4) as $coach)
                            @if($coach->user?->photo_url)
                                <img src="{{ $coach->user->photo_url }}" alt="" class="h-10 w-10 rounded-full border-2 border-[#061d30] object-cover" loading="lazy">
                            @else
                                <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-[#061d30] bg-[#0e4960] text-xs font-bold text-white">{{ strtoupper(substr($coach->user?->name ?? 'C', 0, 1)) }}</span>
                            @endif
                        @endforeach
                    </div>
                    <p class="text-sm leading-6 text-blue-100/70"><strong class="font-bold text-white">{{ $coaches->count() }} pelatih</strong><br>bertumbuh bersama keluarga CSC</p>
                </div>
            </div>

            <div class="hero-visual relative mx-auto w-full max-w-[620px] lg:ml-auto">
                <div class="absolute -inset-4 rounded-[2.6rem] bg-gradient-to-br from-[#00bbd0]/40 via-transparent to-[#70e4dd]/20 blur-2xl" aria-hidden="true"></div>
                <div class="relative rounded-[2.2rem] border border-white/20 bg-white/10 p-2 shadow-[0_36px_100px_rgba(0,0,0,.42)] backdrop-blur-xl">
                    <div class="relative aspect-[0.96] overflow-hidden rounded-[1.8rem] sm:aspect-[1.12] lg:aspect-[0.94]">
                        <img src="{{ asset('images/bgcsc.jpg') }}" alt="Perenang dan pelatih Cikampek Swimming Club di kolam" class="absolute inset-0 h-full w-full object-cover object-center" fetchpriority="high">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#061d30]/90 via-[#061d30]/10 to-[#061d30]/5"></div>
                        <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">
                            <div class="flex items-end justify-between gap-4">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#70e4dd]">Satu lintasan, banyak cerita</p>
                                    <p class="mt-2 max-w-xs text-2xl font-bold leading-tight sm:text-3xl">Komunitas yang tumbuh bersama.</p>
                                </div>
                                <div class="hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/25 bg-white/15 shadow-[inset_0_1px_0_rgba(255,255,255,.35)] backdrop-blur-xl sm:flex" aria-hidden="true">
                                    <svg class="h-7 w-7 text-[#70e4dd]" viewBox="0 0 24 24" fill="none"><path d="M3 15c2.2 0 2.2-2 4.4-2s2.2 2 4.4 2 2.2-2 4.4-2 2.2 2 4.4 2M3 19c2.2 0 2.2-2 4.4-2s2.2 2 4.4 2 2.2-2 4.4-2 2.2 2 4.4 2M5 9.5c1.2-2.4 3.4-4 6.1-4 2.3 0 4.2 1.1 5.5 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                </div>
                            </div>
                        </div>
                        <div class="hero-confidence-card absolute right-4 top-4 rounded-2xl border border-white/25 bg-[#061d30]/40 px-4 py-3 shadow-lg backdrop-blur-xl sm:right-6 sm:top-6">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/60">Mulai dari</p>
                            <p class="mt-1 text-sm font-bold text-white">Belajar dengan percaya diri</p>
                        </div>
                    </div>
                </div>
                <div class="hero-proof-card absolute z-10 hidden items-center gap-3 rounded-2xl border border-white/25 bg-[#061d30]/70 px-4 py-3 shadow-xl backdrop-blur-2xl sm:flex">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#70e4dd]/20 text-[#70e4dd]" aria-hidden="true">✦</span>
                    <span><strong class="block text-sm text-white">Proses yang terarah</strong><small class="text-xs text-white/60">Sesuai tahap perkembangan</small></span>
                </div>
            </div>
        </div>

        <div class="relative mx-auto max-w-7xl px-5 pb-8 sm:px-8 lg:px-12">
            <div class="hero-stats grid grid-cols-2 gap-3 rounded-3xl border border-white/10 bg-white/[0.055] p-4 backdrop-blur-xl sm:grid-cols-4 sm:p-6">
                <div class="px-2 py-2 sm:px-4"><p class="text-2xl font-black text-white sm:text-3xl">{{ $coaches->count() }}</p><p class="mt-1 text-xs font-medium text-blue-100/60 sm:text-sm">Pelatih klub</p></div>
                <div class="px-2 py-2 sm:border-l sm:border-white/10 sm:px-6"><p class="text-2xl font-black text-white sm:text-3xl">{{ $schedules->count() }}</p><p class="mt-1 text-xs font-medium text-blue-100/60 sm:text-sm">Jadwal latihan</p></div>
                <div class="px-2 py-2 sm:border-l sm:border-white/10 sm:px-6"><p class="text-2xl font-black text-white sm:text-3xl">{{ $packages->count() }}</p><p class="mt-1 text-xs font-medium text-blue-100/60 sm:text-sm">Pilihan program</p></div>
                <div class="px-2 py-2 sm:border-l sm:border-white/10 sm:px-6"><p class="text-2xl font-black text-[#70e4dd] sm:text-3xl">CSC</p><p class="mt-1 text-xs font-medium text-blue-100/60 sm:text-sm">Cikampek, Karawang</p></div>
            </div>
        </div>
    </section>

    {{-- Intro / program --}}
    <section id="program" class="relative overflow-hidden bg-[#f3fbfc] py-24 sm:py-32">
        <div class="aqua-orb aqua-orb--pale" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
            <div class="grid gap-14 lg:grid-cols-[0.8fr_1.2fr] lg:items-end">
                <div class="max-w-xl">
                    <p class="section-eyebrow">Lebih dari sekadar berenang</p>
                    <h2 class="section-title mt-4">Latihan hari ini,<br><span class="text-[#0b98ac]">bekal untuk nanti.</span></h2>
                </div>
                <p class="max-w-2xl text-base leading-8 text-slate-600 sm:text-lg">
                    Di Cikampek Swimming Club, perkembangan dibangun langkah demi langkah. Teknik, disiplin, dan rasa percaya diri tumbuh bersama—di dalam maupun di luar kolam.
                </p>
            </div>

            <div class="mt-14 grid gap-5 md:grid-cols-3">
                <article class="tactile-card group">
                    <div class="feature-icon feature-icon--cyan"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3 4 7v5c0 5 3.4 8 8 9 4.6-1 8-4 8-9V7l-8-4Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m8.5 12 2.2 2.2 4.8-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                    <p class="mt-8 text-xs font-bold uppercase tracking-[0.18em] text-[#0b98ac]">01 · Fondasi</p>
                    <h3 class="mt-3 text-xl font-extrabold text-[#09283b]">Teknik yang kuat</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">Belajar teknik renang dengan tahapan latihan yang sesuai kemampuan dan tujuan setiap perenang.</p>
                </article>
                <article class="tactile-card group md:translate-y-5">
                    <div class="feature-icon feature-icon--navy"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.6"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 4 2.8 5.2M20 4l1.2 1.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></div>
                    <p class="mt-8 text-xs font-bold uppercase tracking-[0.18em] text-[#0b98ac]">02 · Konsistensi</p>
                    <h3 class="mt-3 text-xl font-extrabold text-[#09283b]">Progres yang terukur</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">Rutinitas dan evaluasi membantu perenang melihat perkembangan dari waktu ke waktu.</p>
                </article>
                <article class="tactile-card group">
                    <div class="feature-icon feature-icon--mint"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6m3-3h-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                    <p class="mt-8 text-xs font-bold uppercase tracking-[0.18em] text-[#0b98ac]">03 · Kebersamaan</p>
                    <h3 class="mt-3 text-xl font-extrabold text-[#09283b]">Komunitas yang suportif</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">Teman latihan dan pelatih menjadi bagian dari lingkungan yang mendorong perenang terus berkembang.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- Jadwal --}}
    <section id="jadwal" class="bg-white py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl"><p class="section-eyebrow">Temukan waktu latihanmu</p><h2 class="section-title mt-4">Jadwal latihan</h2><p class="mt-4 text-base leading-7 text-slate-600">Pilih jadwal yang sesuai. Detail kelas dan ketersediaan dapat dikonfirmasi saat pendaftaran.</p></div>
                <a href="{{ route('member.register.create') }}" class="aqua-button aqua-button--dark self-start sm:self-auto">Daftar latihan <span aria-hidden="true">↗</span></a>
            </div>

            <div class="mt-12 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse($schedules as $schedule)
                    <article class="schedule-card">
                        <div class="flex items-start justify-between gap-3">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#e7f8fa] text-[#078da3]"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                            <span class="rounded-full bg-[#f0f8f9] px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-[#0b7182]">{{ $schedule->day }}</span>
                        </div>
                        <h3 class="mt-6 text-lg font-extrabold text-[#09283b]">{{ $schedule->time }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ $schedule->place ?: 'Lokasi dikonfirmasi saat pendaftaran' }}</p>
                        <div class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-4">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#d9f5f5] text-xs font-black text-[#087d8d]">{{ strtoupper(substr($schedule->coaches->first()?->user?->name ?? 'C', 0, 1)) }}</span>
                            <div><p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Pelatih</p><p class="mt-0.5 text-sm font-semibold text-slate-700">{{ $schedule->coaches->first()?->user?->name ?? 'Informasi menyusul' }}</p></div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-6 py-14 text-center"><p class="font-semibold text-slate-700">Jadwal latihan akan segera diumumkan.</p><p class="mt-2 text-sm text-slate-500">Hubungi kami untuk mendapatkan informasi terbaru.</p></div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Paket --}}
    <section id="paket" class="relative overflow-hidden bg-[#061d30] py-24 text-white sm:py-32">
        <div class="aqua-orb aqua-orb--two" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
            <div class="mx-auto max-w-2xl text-center"><p class="section-eyebrow section-eyebrow--light">Program latihan</p><h2 class="mt-4 text-4xl font-black tracking-tight sm:text-5xl">Pilih langkah awalmu.</h2><p class="mx-auto mt-5 max-w-xl text-base leading-7 text-blue-100/65">Temukan paket latihan yang paling sesuai. Tim kami siap membantu menentukan program yang tepat.</p></div>
            <div class="mt-14 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @forelse($packages as $package)
                    <article class="package-card">
                        <div class="flex items-center justify-between"><span class="rounded-full border border-[#70e4dd]/25 bg-[#70e4dd]/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-[#70e4dd]">Program CSC</span><span class="text-xl text-[#70e4dd]" aria-hidden="true">✦</span></div>
                        <h3 class="mt-7 text-2xl font-extrabold text-white">{{ $package->name }}</h3>
                        <p class="mt-4 min-h-[3.5rem] text-sm leading-6 text-blue-100/65">{{ $package->description ?: 'Program latihan renang dengan pendampingan pelatih Cikampek Swimming Club.' }}</p>
                        <p class="mt-7 text-3xl font-black tracking-tight text-white">Rp {{ number_format($package->price, 0, ',', '.') }}<span class="ml-1 text-xs font-medium tracking-normal text-blue-100/50">/ paket</span></p>
                        <a href="{{ route('member.register.create') }}" class="aqua-button aqua-button--primary mt-8 w-full justify-center">Pilih program <span aria-hidden="true">↗</span></a>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl border border-white/15 bg-white/5 px-6 py-14 text-center text-blue-100/70">Informasi program segera tersedia.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Pelatih --}}
    <section id="pelatih" class="bg-[#f3fbfc] py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div><p class="section-eyebrow">Orang di balik setiap progres</p><h2 class="section-title mt-4">Kenalan dengan pelatih.</h2></div>
                <p class="max-w-md text-sm leading-7 text-slate-600">Pelatih mendampingi proses latihan dan membantu perenang membangun fondasi yang kuat.</p>
            </div>
            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @forelse($coaches as $coach)
                    <article class="coach-card group">
                        <div class="relative aspect-[0.92] overflow-hidden rounded-[1.35rem] bg-gradient-to-br from-[#d8f2f4] to-[#e8eef3]">
                            @if($coach->user?->photo_url)
                                <img src="{{ $coach->user->photo_url }}" alt="Foto {{ $coach->user->name }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.04]" loading="lazy">
                            @else
                                <div class="flex h-full items-center justify-center text-6xl font-black text-[#0b7182]/25">{{ strtoupper(substr($coach->user?->name ?? 'C', 0, 1)) }}</div>
                            @endif
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#061d30]/80 to-transparent p-5 pt-16"><span class="rounded-full border border-white/25 bg-white/15 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-white backdrop-blur-lg">Coach CSC</span></div>
                        </div>
                        <div class="px-1 pb-1 pt-4"><h3 class="font-extrabold text-[#09283b]">{{ $coach->user?->name ?? 'Pelatih CSC' }}</h3><p class="mt-1 text-sm text-slate-500">Pelatih renang</p></div>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl bg-white p-10 text-center text-slate-500">Profil pelatih akan segera tersedia.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Gallery --}}
    <section id="galeri" class="relative isolate overflow-hidden bg-[#061d30] py-24 sm:py-32">
        <div class="aqua-grid pointer-events-none absolute inset-x-0 top-0 h-72 opacity-60"></div>
        <div class="gallery-water-orb pointer-events-none absolute -right-40 top-20 h-[32rem] w-[32rem] rounded-full"></div>
        <div class="relative mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
            <div class="mb-10 flex flex-col gap-6 sm:mb-14 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="section-eyebrow section-eyebrow--light">Galeri Cikampek Swimming Club</p>
                    <h2 class="mt-4 text-4xl font-black leading-[1.03] tracking-[-.045em] text-white sm:text-5xl lg:text-6xl">Aksi, latihan, <span class="text-[#70e4dd]">kebersamaan.</span></h2>
                </div>
                <p class="max-w-sm text-sm leading-7 text-blue-100/65 sm:pb-1">Dari latihan pertama sampai berdiri di podium, semua tumbuh dari proses dan kebersamaan.</p>
            </div>

            <div class="gallery-experience" x-data="{
                active: 0,
                items: [
                    { src: @js(asset('images/IMG-20251010-WA0056.jpg')), alt: 'Atlet CSC merayakan pencapaian bersama', title: 'Pencapaian dirayakan bersama', tag: 'Kebersamaan' },
                    { src: @js(asset('images/IMG-20251010-WA0076.jpg')), alt: 'Suasana latihan Cikampek Swimming Club', title: 'Satu lintasan, banyak progres', tag: 'Ritme latihan' },
                    { src: @js(asset('images/IMG-20251010-WA0079.jpg')), alt: 'Atlet Cikampek Swimming Club tumbuh sebagai tim', title: 'Tumbuh kuat sebagai tim', tag: 'Team CSC' },
                    { src: @js(asset('images/IMG-20251012-WA0050.jpg')), alt: 'Atlet dan pelatih CSC di tepi kolam', title: 'Energi di balik setiap sesi', tag: 'Di tepi kolam' }
                ],
                select(index) { this.active = index },
                next() { this.active = (this.active + 1) % this.items.length },
                prev() { this.active = (this.active - 1 + this.items.length) % this.items.length }
            }" @keydown.left.window="prev()" @keydown.right.window="next()">
                <div class="gallery-stage" aria-live="polite">
                    <template x-for="(item, index) in items" :key="item.src">
                        <img x-show="active === index" x-transition.opacity.duration.500ms :src="item.src" :alt="item.alt" :fetchpriority="index === 0 ? 'high' : 'auto'" :loading="index === 0 ? 'eager' : 'lazy'">
                    </template>
                    <div class="gallery-stage-shade"></div>
                    <div class="gallery-stage-topline"><span class="gallery-live-dot"></span><span>CSC · MOMENTS IN MOTION</span></div>
                    <div class="gallery-stage-content">
                        <div class="min-w-0">
                            <span class="gallery-tag" x-text="items[active].tag"></span>
                            <h3 class="mt-3 max-w-xl text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl" x-text="items[active].title"></h3>
                            <p class="mt-2 text-sm text-white/70">Proses kecil hari ini, cerita besar nanti.</p>
                        </div>
                        <div class="gallery-controls">
                            <span class="mr-1 hidden text-xs font-bold tabular-nums text-white/70 sm:inline"><span x-text="String(active + 1).padStart(2, '0')"></span><span class="mx-1 text-white/35">/</span><span x-text="String(items.length).padStart(2, '0')"></span></span>
                            <button type="button" class="gallery-arrow" @click="prev()" aria-label="Foto sebelumnya"><span aria-hidden="true">←</span></button>
                            <button type="button" class="gallery-arrow" @click="next()" aria-label="Foto berikutnya"><span aria-hidden="true">→</span></button>
                        </div>
                    </div>
                </div>

                <div class="gallery-thumbnails" aria-label="Pilih foto galeri">
                    <template x-for="(item, index) in items" :key="item.src + '-thumb'">
                        <button type="button" class="gallery-thumb" :class="active === index ? 'gallery-thumb--active' : ''" :aria-pressed="active === index" :aria-label="'Tampilkan foto: ' + item.title" @click="select(index)">
                            <img :src="item.src" :alt="''" loading="lazy">
                            <span class="gallery-thumb-copy"><small x-text="item.tag"></small><strong x-text="item.title"></strong></span>
                            <span class="gallery-thumb-index" x-text="String(index + 1).padStart(2, '0')"></span>
                        </button>
                    </template>
                    <p class="gallery-hint"><span aria-hidden="true">↔</span> Pilih momen untuk melihat cerita berikutnya</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Stories --}}
    <section id="berita" class="bg-[#f3fbfc] py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-12">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between"><div><p class="section-eyebrow">Berita & pengumuman</p><h2 class="section-title mt-4">Kabar terbaru CSC.</h2></div><p class="max-w-md text-sm leading-7 text-slate-600">Info kegiatan, pengumuman, dan artikel resmi dari Cikampek Swimming Club.</p></div>
            <div class="mt-12 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @forelse($posts as $post)
                    <article class="story-card group">
                        <div class="relative aspect-[1.55] overflow-hidden bg-[#dceff1]"><img src="{{ $post->file_path ? Storage::url($post->file_path) : asset('images/bgcsc.jpg') }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" loading="lazy"><span class="absolute left-4 top-4 rounded-full border border-white/30 bg-white/80 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-[#0b7182] backdrop-blur-lg">Kabar CSC</span></div>
                        <div class="p-6"><p class="text-xs font-semibold text-slate-400">{{ \Carbon\Carbon::parse($post->created_at)->translatedFormat('d F Y') }}</p><h3 class="mt-3 line-clamp-2 text-xl font-extrabold leading-snug text-[#09283b]">{{ $post->title }}</h3><div class="mt-3 line-clamp-3 text-sm leading-6 text-slate-600">{{ strip_tags($post->description) }}</div></div>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center"><p class="font-semibold text-slate-700">Belum ada cerita baru.</p><p class="mt-2 text-sm text-slate-500">Kabar dan kegiatan CSC akan tampil di sini.</p></div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section id="kontak" class="relative overflow-hidden bg-[#0e4960] py-20 text-white sm:py-28">
        <div class="aqua-orb aqua-orb--one" aria-hidden="true"></div>
        <div class="relative mx-auto flex max-w-7xl flex-col gap-8 px-5 sm:px-8 md:flex-row md:items-center md:justify-between lg:px-12">
            <div class="max-w-2xl"><p class="text-xs font-bold uppercase tracking-[0.24em] text-[#70e4dd]">Siap memulai?</p><h2 class="mt-4 text-3xl font-black tracking-tight sm:text-5xl">Satu langkah kecil bisa membuka perjalanan baru.</h2><p class="mt-4 max-w-xl text-sm leading-7 text-white/70 sm:text-base">Tanya tentang jadwal dan program latihan kami. Tim CSC siap membantu.</p></div>
            <div class="flex shrink-0 flex-col gap-3 sm:flex-row md:flex-col"><a href="{{ route('member.register.create') }}" class="aqua-button aqua-button--primary justify-center">Daftar sekarang <span aria-hidden="true">↗</span></a><a href="tel:+6285894961449" class="aqua-button aqua-button--glass justify-center">Hubungi CSC</a></div>
        </div>
    </section>
@endsection
