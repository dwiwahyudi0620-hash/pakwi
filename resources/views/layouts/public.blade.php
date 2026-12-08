<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDescription ?? setting('seo_description', 'Portofolio Dwi Wahyudi (Pak Wi) — Guru Informatika SMAN 2 Kota Mojokerto.') }}">
    <meta name="theme-color" content="#070D1A">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <title>{{ ($title ?? null) ? $title . ' — ' : '' }}{{ setting('site_name', 'Pak Wi') }} · {{ setting('site_title', 'Dwi Wahyudi') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="cosmic-bg min-h-screen flex flex-col font-sans antialiased">
    <div class="fixed inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="absolute inset-0 cosmic-grid"></div>
        <span class="star" style="top:12%;left:8%;animation-delay:.4s"></span>
        <span class="star" style="top:22%;left:82%;animation-delay:1.2s"></span>
        <span class="star" style="top:38%;left:55%;animation-delay:2s"></span>
        <span class="star" style="top:64%;left:12%;animation-delay:.8s"></span>
        <span class="star" style="top:78%;left:88%;animation-delay:1.8s"></span>
        <span class="star" style="top:6%;left:48%;animation-delay:2.6s"></span>
    </div>

    <header class="relative z-40 sticky top-0 glass">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ open: false }">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="/images/logo-nav.png" alt="Pak Wi" class="w-9 h-9 rounded-xl object-cover shadow-glow">
                    <span class="leading-tight">
                        <span class="block font-extrabold text-white tracking-tight">Pak Wi</span>
                        <span class="block text-[11px] font-mono text-cyan-300/80 tracking-widest uppercase">pakwi.my.id</span>
                    </span>
                </a>
                <div class="hidden md:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('home') ? 'text-cyan-300' : 'text-slate-300' }}">Beranda</a>
                    <a href="{{ route('about') }}" class="px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('about') ? 'text-cyan-300' : 'text-slate-300' }}">Tentang</a>
                    <a href="{{ route('portfolio') }}" class="px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('portfolio*') ? 'text-cyan-300' : 'text-slate-300' }}">Portofolio</a>
                    <a href="{{ route('apps') }}" class="px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('apps') ? 'text-cyan-300' : 'text-slate-300' }}">Aplikasi</a>
                    <a href="{{ route('news') }}" class="px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('news*') ? 'text-cyan-300' : 'text-slate-300' }}">Berita</a>
                    <a href="{{ route('contact') }}" class="px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('contact') ? 'text-cyan-300' : 'text-slate-300' }}">Kontak</a>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('apps') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-sm font-bold shadow-glow-amber transition">
                        Buka Aplikasi
                    </a>
                    <button @click="open = !open" class="md:hidden p-2 rounded-lg hover:bg-white/5 text-slate-300" aria-label="Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                </div>
            </div>
            <div x-show="open" x-cloak class="md:hidden pb-4 space-y-1 text-sm font-medium">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 text-slate-200">Beranda</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 text-slate-200">Tentang</a>
                <a href="{{ route('portfolio') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 text-slate-200">Portofolio</a>
                <a href="{{ route('apps') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 text-slate-200">Aplikasi</a>
                <a href="{{ route('news') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 text-slate-200">Berita</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 text-slate-200">Kontak</a>
            </div>
        </nav>
    </header>

    <main class="relative z-10 flex-1">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 text-emerald-200 px-4 py-3 text-sm">{{ session('success') }}</div>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="relative z-10 mt-16 border-t border-white/10 bg-cosmic-950/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid gap-10 md:grid-cols-3">
            <div>
                <div class="flex items-center gap-3">
                    <img src="/images/logo-nav.png" alt="Pak Wi" class="w-9 h-9 rounded-xl object-cover">
                    <div>
                        <p class="font-extrabold text-white">Dwi Wahyudi, S.Kom., M.Pd.</p>
                        <p class="text-xs text-slate-400">Guru Informatika &amp; KKA · SMAN 2 Kota Mojokerto</p>
                    </div>
                </div>
                <p class="mt-4 text-sm text-slate-400 leading-relaxed">{{ setting('tagline', 'Guru yang mengajar, engineer yang membangun.') }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach (social_links() as $key => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-full glass text-xs font-semibold text-slate-200 hover:text-cyan-300 transition">{{ ucfirst($key) }}</a>
                    @endforeach
                    @if (setting('cv_url'))
                        <a href="{{ setting('cv_url') }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-full glass text-xs font-semibold text-slate-200 hover:text-cyan-300 transition">CV</a>
                    @endif
                </div>
            </div>
            <div>
                <p class="font-bold text-white mb-3">Jelajahi</p>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><a class="hover:text-cyan-300" href="{{ route('about') }}">Tentang Pak Wi</a></li>
                    <li><a class="hover:text-cyan-300" href="{{ route('portfolio') }}">Portofolio &amp; Karya</a></li>
                    <li><a class="hover:text-cyan-300" href="{{ route('apps') }}">Direktori Aplikasi</a></li>
                    <li><a class="hover:text-cyan-300" href="{{ route('news') }}">Berita &amp; Kegiatan</a></li>
                    <li><a class="hover:text-cyan-300" href="{{ route('contact') }}">Kontak</a></li>
                </ul>
            </div>
            <div>
                <p class="font-bold text-white mb-3">Kontak</p>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li>{{ setting('location', 'SMAN 2 Kota Mojokerto, Jawa Timur') }}</li>
                    @if (setting('email'))
                        <li><a class="hover:text-cyan-300" href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></li>
                    @else
                        <li class="text-slate-500">Email publik: belum diisi — hubungi lewat formulir Kontak.</li>
                    @endif
                    @if (setting('whatsapp'))
                        <li><a class="hover:text-cyan-300" href="{{ setting('whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a></li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="border-t border-white/5 py-4 text-center text-xs text-slate-500">
            © {{ date('Y') }} Dwi Wahyudi · pakwi.my.id — Dibangun dengan Laravel.
        </div>
    </footer>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js').catch(function () {});
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
