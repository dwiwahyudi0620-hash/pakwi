<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#070D1A">
    <title>{{ ($title ?? 'Dashboard') }} — Admin · Pak Wi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="cosmic-bg min-h-screen font-sans antialiased text-slate-200">
<div class="min-h-screen lg:flex" x-data="{ sidebar: false }">
    {{-- Sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-40 w-64 bg-cosmic-950/95 border-r border-white/10 transform transition-transform lg:translate-x-0 lg:static lg:shrink-0" :class="sidebar ? 'translate-x-0' : '-translate-x-full'">
        <div class="flex items-center justify-between h-16 px-5 border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center font-mono font-bold text-white text-sm">PW</span>
                <span class="font-extrabold text-white">Admin · Pak Wi</span>
            </a>
            <button @click="sidebar = false" class="lg:hidden p-1.5 rounded-lg hover:bg-white/5" aria-label="Tutup menu">✕</button>
        </div>
        <nav class="p-4 space-y-1 text-sm font-medium">
            @php
                $nav = [
                    ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'match' => 'admin.dashboard'],
                    ['route' => 'admin.projects.index', 'label' => 'Proyek & Aplikasi', 'match' => 'admin.projects.*'],
                    ['route' => 'admin.files.index', 'label' => 'Berkas', 'match' => 'admin.files.*'],
                    ['route' => 'admin.posts.index', 'label' => 'Berita', 'match' => 'admin.posts.*'],
                    ['route' => 'admin.ai.index', 'label' => 'Berita AI', 'match' => 'admin.ai.*'],
                    ['route' => 'admin.about.index', 'label' => 'Tentang', 'match' => 'admin.about.*'],
                    ['route' => 'admin.jasa.index', 'label' => 'Jasa Portofolio', 'match' => 'admin.jasa.*'],
                    ['route' => 'admin.messages.index', 'label' => 'Pesan Masuk', 'match' => 'admin.messages.*'],
                    ['route' => 'admin.users.index', 'label' => 'Pengguna', 'match' => 'admin.users.*'],
                    ['route' => 'admin.settings.index', 'label' => 'Pengaturan', 'match' => 'admin.settings.*'],
                ];
            @endphp
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}" class="block px-3 py-2.5 rounded-xl {{ request()->routeIs($item['match']) ? 'bg-cyan-500/15 text-cyan-300' : 'text-slate-300 hover:bg-white/5' }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>
        <div class="p-4 mt-auto">
            <a href="{{ route('home') }}" target="_blank" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-white/5">Lihat Situs Publik ↗</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left px-3 py-2.5 rounded-xl text-sm font-medium text-red-300 hover:bg-red-500/10">Keluar</button>
            </form>
        </div>
    </aside>
    <div class="fixed inset-0 bg-black/60 z-30 lg:hidden" x-show="sidebar" x-cloak @click="sidebar = false"></div>

    {{-- Konten --}}
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="sticky top-0 z-20 glass">
            <div class="flex items-center gap-3 h-16 px-4 sm:px-6">
                <button @click="sidebar = true" class="lg:hidden p-2 rounded-lg hover:bg-white/5" aria-label="Buka menu">☰</button>
                <h1 class="text-lg font-bold text-white truncate">{{ $title ?? 'Dashboard' }}</h1>
                <div class="ml-auto flex items-center gap-3 text-sm">
                    <span class="hidden sm:block text-slate-400">{{ auth()->user()->name }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-amber-500/15 text-amber-300 text-xs font-bold">ADMIN</span>
                </div>
            </div>
        </header>
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-500/40 bg-emerald-500/10 text-emerald-200 px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-500/40 bg-red-500/10 text-red-200 px-4 py-3 text-sm">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
        <footer class="px-6 py-4 text-xs text-slate-500">Panel admin pakwi.my.id · hanya untuk pemilik.</footer>
    </div>
</div>
@stack('scripts')
</body>
</html>
