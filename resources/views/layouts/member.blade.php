<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#061d30">
    <title>@yield('title', 'Portal Member') — Cikampek Swimming Club</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    @livewireStyles
</head>
<body class="member-portal min-h-screen font-sans text-[#09283b] antialiased">
    @include('components.demo-badge')
    @yield('content')
    @stack('scripts')
    @livewireScripts
</body>
</html>
