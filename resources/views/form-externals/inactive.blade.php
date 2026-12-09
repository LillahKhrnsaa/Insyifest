@extends('layouts.app')

@section('content')
<div class="external-inactive-page min-h-[75vh] flex flex-col items-center justify-center px-4 py-16">
    <div class="external-inactive-card max-w-lg text-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-14 w-14 mb-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 4.5c-4.694 0-8.5 3.806-8.5 8.5s3.806 8.5 8.5 8.5 8.5-3.806 8.5-8.5S16.694 4.5 12 4.5z" />
        </svg>
        <p class="external-inactive-kicker">FORM TIDAK AKTIF</p>
        <h1 class="mt-3 text-2xl font-black mb-2">Pendaftaran belum dibuka.</h1>
        <p class="mt-3">Form <span class="font-semibold">"{{ $form->title }}"</span> saat ini belum dapat diakses.
        Silakan coba lagi nanti.</p>
        <a href="{{ route('landing') }}" class="external-inactive-link mt-7 inline-flex items-center gap-2">
            Kembali ke beranda <span aria-hidden="true">↗</span>
        </a>

    </div>
</div>
@endsection
