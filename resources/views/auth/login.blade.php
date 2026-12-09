<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#061d30">
    <title>Masuk — Aqua Motion | Cikampek Swimming Club</title>
    <meta name="description" content="Masuk ke portal anggota Cikampek Swimming Club.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#061d30] font-sans text-[#09283b] antialiased">
    <main class="login-page">
        <div class="login-layout">
            <section class="login-showcase" aria-label="Cikampek Swimming Club">
                <img class="login-showcase-image" src="{{ asset('images/bgcsc.jpg') }}" alt="Perenang dan pelatih Cikampek Swimming Club di kolam">
                <div class="login-showcase-overlay"></div>
                <div class="login-showcase-grid" aria-hidden="true"></div>

                <div class="login-showcase-top">
                    <a href="{{ route('landing') }}" class="login-brand" aria-label="Aqua Motion, kembali ke beranda">
                        <span class="login-brand-mark"><img src="{{ asset('images/logocsc.png') }}" alt=""></span>
                        <span><strong>Cikampek Swimming Club</strong><small>Aqua Motion</small></span>
                    </a>
                    <span class="login-secure"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 10V7a5 5 0 0 1 10 0v3m-11 0h12a2 2 0 0 1 2 2v8H4v-8a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 14v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg> Portal anggota</span>
                </div>

                <div class="login-showcase-copy">
                    <span class="login-overline"><i></i> TUMBUH KUAT. MELAJU LEBIH JAUH.</span>
                    <h1>Perjalananmu<br><span>berlanjut di sini.</span></h1>
                    <p>Masuk untuk melihat jadwal, progres latihan, dan kabar terbaru dari keluarga CSC.</p>
                </div>

                <div class="login-showcase-footer">
                    <span class="login-watermark">CSC <i>·</i> KARAWANG</span>
                    <span class="login-photo-caption"><i></i> Satu lintasan, banyak cerita</span>
                </div>
            </section>

            <section class="login-panel" aria-labelledby="login-title">
                <div class="login-panel-top sm:hidden">
                    <a href="{{ route('landing') }}" class="login-brand" aria-label="Aqua Motion, kembali ke beranda">
                        <span class="login-brand-mark"><img src="{{ asset('images/logocsc.png') }}" alt=""></span>
                        <span><strong>Cikampek Swimming Club</strong><small>Aqua Motion</small></span>
                    </a>
                    <span class="login-secure"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 10V7a5 5 0 0 1 10 0v3m-11 0h12a2 2 0 0 1 2 2v8H4v-8a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg> Aman</span>
                </div>

                <div class="login-card">
                    <div class="login-heading">
                        <span class="login-heading-kicker">SELAMAT DATANG KEMBALI</span>
                        <h2 id="login-title">Masuk ke akunmu.</h2>
                        <p>Gunakan nomor telepon dan kata sandi yang terdaftar.</p>
                    </div>

                    @if($errors->any())
                        <div class="login-alert login-alert--error" role="alert">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M12 8v5m0 3h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            <p>{{ $errors->first() }}</p>
                        </div>
                    @endif

                    @if(session('status'))
                        <div class="login-alert login-alert--success" role="status">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="m8 12 2.5 2.5L16 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <p>{{ session('status') }}</p>
                        </div>
                    @endif

                    <form class="login-form" action="{{ route('login') }}" method="POST" x-data="{ showPassword: false }">
                        @csrf
                        <div class="login-field">
                            <label for="phone">Nomor telepon</label>
                            <div class="login-input-wrap">
                                <svg class="login-input-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3h3l2 5-2 1.5a15 15 0 0 0 4.5 4.5L16 12l5 2v3a3 3 0 0 1-3 3C10 20 4 14 4 6a3 3 0 0 1 3-3Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <input id="phone" name="phone" type="tel" required value="{{ old('phone') }}" placeholder="Contoh: 08123456789" autocomplete="tel" autofocus>
                            </div>
                        </div>

                        <div class="login-field">
                            <div class="login-label-row">
                                <label for="password">Kata sandi</label>
                                @if(Route::has('password.request'))
                                    <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                                @endif
                            </div>
                            <div class="login-input-wrap">
                                <svg class="login-input-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                                <input :type="showPassword ? 'text' : 'password'" id="password" name="password" required placeholder="Masukkan kata sandi" autocomplete="current-password">
                                <button class="login-password-toggle" type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                                    <svg x-show="!showPassword" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7"/></svg>
                                    <svg x-show="showPassword" x-cloak viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.2 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.6M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.3 6 9.5 6c1.4 0 2.6-.3 3.7-.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                                </button>
                            </div>
                        </div>

                        <label class="login-remember" for="remember">
                            <input id="remember" name="remember" type="checkbox" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <span>Ingat saya di perangkat ini</span>
                        </label>

                        <button type="submit" class="login-submit">
                            <span>Masuk ke portal</span>
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </form>

                    <div class="login-register-prompt">
                        <p>Belum menjadi bagian dari CSC?</p>
                        <a href="{{ route('member.register.create') }}">Daftar sebagai member <span aria-hidden="true">↗</span></a>
                    </div>

                    <div class="login-card-footer">
                        <a href="{{ route('landing') }}"><span aria-hidden="true">←</span> Kembali ke beranda</a>
                        <span>© {{ date('Y') }} Cikampek Swimming Club</span>
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
