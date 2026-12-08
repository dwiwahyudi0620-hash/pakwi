<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#070D1A">
        <title>{{ config('app.name', 'Pak Wi') }} — Masuk</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="cosmic-bg font-sans antialiased text-slate-200">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative">
            <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
                <div class="absolute inset-0 cosmic-grid"></div>
                <span class="star" style="top:15%;left:20%;animation-delay:.5s"></span>
                <span class="star" style="top:30%;left:75%;animation-delay:1.5s"></span>
                <span class="star" style="top:70%;left:10%;animation-delay:2s"></span>
            </div>
            <div class="relative text-center">
                <a href="/" class="inline-flex items-center gap-3">
                    <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center font-mono font-bold text-white text-lg shadow-glow">PW</span>
                    <span class="text-left leading-tight">
                        <span class="block font-extrabold text-white text-xl">Pak Wi</span>
                        <span class="block text-[11px] font-mono text-cyan-300/80 tracking-widest uppercase">pakwi.my.id</span>
                    </span>
                </a>
            </div>
            <div class="relative w-full sm:max-w-md mt-8 px-6 py-8 glass-card overflow-hidden">
                {{ $slot }}
            </div>
            <p class="relative mt-6 text-xs text-slate-500">Area admin — hanya untuk pemilik situs.</p>
        </div>
    </body>
</html>
