@extends('layouts.public')

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[42rem] h-[42rem] rounded-full bg-blue-600/20 blur-3xl" aria-hidden="true"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-16 sm:pt-20 sm:pb-24 relative">
        <div class="grid lg:grid-cols-5 gap-12 items-center">
            <div class="lg:col-span-3">
                <p class="inline-flex items-center gap-2 px-3 py-1 rounded-full glass text-xs font-semibold text-cyan-300 tracking-wide">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    PENGAJAR · PENGEMBANG APLIKASI · NETWORK ENGINEER
                </p>
                <h1 class="mt-6 text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-[1.05] tracking-tight">
                    {{ setting('hero_title', 'Dwi Wahyudi') }}
                </h1>
                <p class="mt-4 text-xl sm:text-2xl font-semibold text-amber-400">{{ setting('hero_subtitle', 'Pak Wi') }}</p>
                <p class="mt-4 text-slate-300 text-lg leading-relaxed max-w-2xl">{{ setting('hero_text', 'Pengajar Koding & Kecerdasan Artifisial (KKA) dan Informatika sejak 2008. Membangun aplikasi pendidikan, sistem pemerintahan, dan layanan publik yang dipakai nyata.') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('apps') }}" class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold shadow-glow hover:opacity-90 transition">Jelajahi Aplikasi</a>
                    <a href="{{ route('about') }}" class="px-6 py-3 rounded-xl glass text-white font-bold hover:bg-white/10 transition">Tentang Pak Wi</a>
                </div>
                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach (['Ketua MGMP Informatika Kota Mojokerto', 'Ketua DPW AGTIKNAS Jatim', 'Guru Penggerak A09', 'Co-Kapten Belajar.id'] as $role)
                        <span class="px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs font-medium text-slate-300">{{ $role }}</span>
                    @endforeach
                </div>
            </div>
            <div class="lg:col-span-2">
                <div class="glass-card p-6 animate-float">
                    @if (setting('profile_photo_url'))
                        <img src="{{ setting('profile_photo_url') }}" alt="Foto Dwi Wahyudi" class="w-full aspect-[4/5] object-cover rounded-2xl">
                    @else
                        <div class="w-full aspect-[4/5] rounded-2xl bg-gradient-to-br from-blue-700 via-cosmic-800 to-cyan-700 flex flex-col items-center justify-center text-center p-6">
                            <span class="text-7xl font-mono font-bold text-white/90">PW</span>
                            <span class="mt-3 text-sm text-white/70">Dwi Wahyudi, S.Kom., M.Pd.</span>
                            <span class="text-xs text-white/50 mt-1">Foto profil belum diunggah — dapat diisi lewat Pengaturan di dashboard admin.</span>
                        </div>
                    @endif
                    <div class="mt-5 space-y-2 text-sm">
                        <div class="flex justify-between border-b border-white/5 pb-2"><span class="text-slate-400">Bidang</span><span class="text-white font-semibold">KKA &amp; Informatika</span></div>
                        <div class="flex justify-between border-b border-white/5 pb-2"><span class="text-slate-400">Sejak</span><span class="text-white font-semibold">2008</span></div>
                        <div class="flex justify-between border-b border-white/5 pb-2"><span class="text-slate-400">Pendidikan</span><span class="text-white font-semibold">S2 Pendidikan Bisnis FEB UM</span></div>
                        <div class="flex justify-between border-b border-white/5 pb-2"><span class="text-slate-400">Predikat S2</span><span class="text-amber-400 font-semibold">Wisudawan Terbaik · IPK 4,00</span></div>
                    <div class="flex justify-between"><span class="text-slate-400">Networking</span><span class="text-white font-semibold">MTCNA · MTCRE</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Statistik --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($stats as $stat)
            <div class="glass-card p-6 text-center">
                <p class="text-3xl sm:text-4xl font-extrabold text-white">{{ $stat['value'] }}</p>
                <p class="mt-1 text-sm text-slate-400">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Kemampuan --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="mb-6">
        <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Kemampuan</p>
        <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">Mengajar, membangun aplikasi &amp; merancang jaringan</h2>
    </div>
    <div class="grid md:grid-cols-3 gap-5">
        <article class="glass-card p-6">
            <p class="text-3xl" aria-hidden="true">🎓</p>
            <h3 class="mt-3 text-lg font-bold text-white">Pengajar KKA &amp; Informatika</h3>
            <p class="mt-2 text-sm text-slate-400 leading-relaxed">Mengajar Koding &amp; Kecerdasan Artifisial dan Informatika sejak 2008, tersertifikasi pendidik, Guru Penggerak Angkatan 9, dan memimpin MGMP Informatika Kota Mojokerto serta DPW AGTIKNAS Jawa Timur.</p>
        </article>
        <article class="glass-card p-6">
            <p class="text-3xl" aria-hidden="true">💻</p>
            <h3 class="mt-3 text-lg font-bold text-white">Pengembang Aplikasi</h3>
            <p class="mt-2 text-sm text-slate-400 leading-relaxed">Membangun aplikasi pendidikan dan non-pendidikan yang dipakai nyata — aplikasi belajar dan ujian, sistem pemerintahan seperti Satpol PP, perpustakaan kota, dan layanan publik.</p>
        </article>
        <article class="glass-card p-6 border border-cyan-500/30">
            <p class="text-3xl" aria-hidden="true">🌐</p>
            <h3 class="mt-3 text-lg font-bold text-white">Network Engineer, Administrator &amp; Designer</h3>
            <p class="mt-2 text-sm text-slate-400 leading-relaxed">Merancang, mengonfigurasi, dan mengelola jaringan sekolah dan instansi: router MikroTik (OSPF, failover, load balancing, QoS, firewall/NAT, DHCP, hotspot/PPPoE), server Linux dan Windows Server, keamanan jaringan, serta monitoring server dan jaringan. Bersertifikat MTCNA &amp; MTCRE, Koordinator IT sekolah sejak 2010.</p>
        </article>
    </div>
</section>

{{-- Layanan web portofolio guru & dosen --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="rounded-3xl glass-card p-8 sm:p-10 grid lg:grid-cols-3 gap-8 items-center">
        <div class="lg:col-span-2">
            <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Layanan</p>
            <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">Web Portofolio untuk Guru &amp; Dosen</h2>
            <p class="mt-3 text-slate-400 leading-relaxed max-w-2xl">Satu tautan profesional untuk profil, karya, materi ajar, publikasi, dan Tridarma Anda. Domain sendiri, tampil baik di HP, dan konten awal dibantu susunkan dari CV Anda — mulai Rp499.000 sekali bayar.</p>
            <div class="mt-5 flex flex-wrap gap-2">
                @foreach (['Profil & materi ajar', 'Publikasi · SINTA · Scholar', 'Domain sendiri', 'Bantuan isi konten'] as $chip)
                    <span class="px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs font-medium text-slate-300">{{ $chip }}</span>
                @endforeach
            </div>
        </div>
        <div class="flex lg:justify-end">
            <a href="{{ route('layanan.portofolio') }}" class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold shadow-glow hover:opacity-90 transition">Lihat Paket &amp; Harga</a>
        </div>
    </div>
</section>

{{-- Aplikasi unggulan --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="flex items-end justify-between gap-4 mb-6">
        <div>
            <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Aplikasi Unggulan</p>
            <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">Pendidikan, pemerintahan &amp; layanan publik</h2>
        </div>
        <a href="{{ route('apps') }}" class="hidden sm:inline-flex shrink-0 text-sm font-semibold text-cyan-300 hover:text-cyan-200">Semua aplikasi →</a>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($featuredApps as $app)
            @include('partials.project-card', ['project' => $app])
        @endforeach
    </div>
</section>

{{-- Berita terbaru --}}
@if ($latestPosts->count())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="flex items-end justify-between gap-4 mb-6">
        <div>
            <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Berita Terbaru</p>
            <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">Kegiatan &amp; kabar terbaru</h2>
        </div>
        <a href="{{ route('news') }}" class="hidden sm:inline-flex shrink-0 text-sm font-semibold text-cyan-300 hover:text-cyan-200">Semua berita →</a>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($latestPosts as $post)
            @include('partials.post-card', ['post' => $post])
        @endforeach
    </div>
</section>
@endif

{{-- Berkas & Unduhan (hanya tampil bila ada berkas yang ditandai tampil di frontpage) --}}
@if ($frontpageFiles->count())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="flex items-end justify-between gap-4 mb-6">
        <div>
            <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Berkas &amp; Unduhan</p>
            <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">Berkas untuk diunduh</h2>
        </div>
        <a href="{{ route('files.index') }}" class="hidden sm:inline-flex shrink-0 text-sm font-semibold text-cyan-300 hover:text-cyan-200">Semua berkas →</a>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($frontpageFiles as $file)
            <article class="glass-card p-6 flex flex-col">
                <div class="flex items-start justify-between gap-3">
                    <span class="px-2.5 py-1 rounded-full bg-cyan-500/15 text-cyan-300 text-xs font-bold uppercase tracking-wide">{{ $file->extension() ?: 'berkas' }}</span>
                    @if ($file->category)
                        <span class="text-xs text-slate-400">{{ $file->category }}</span>
                    @endif
                </div>
                <h3 class="mt-4 text-lg font-bold text-white leading-snug">{{ $file->title }}</h3>
                @if ($file->description)
                    <p class="mt-2 text-sm text-slate-400 leading-relaxed flex-1">{{ \Illuminate\Support\Str::limit($file->description, 120) }}</p>
                @else
                    <p class="flex-1"></p>
                @endif
                <p class="mt-4 text-xs text-slate-500">{{ $file->humanSize() }} · {{ number_format($file->download_count, 0, ',', '.') }}× diunduh</p>
                <a href="{{ $file->downloadUrl() }}" class="mt-4 text-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-sm font-bold hover:opacity-90 transition">Unduh</a>
            </article>
        @endforeach
    </div>
</section>
@endif

{{-- CTA --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-4">
    <div class="rounded-3xl bg-gradient-to-r from-blue-700 via-cosmic-800 to-cyan-700 p-8 sm:p-12 text-center relative overflow-hidden">
        <div class="absolute inset-0 cosmic-grid opacity-40" aria-hidden="true"></div>
        <div class="relative">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Punya ide aplikasi atau kebutuhan jaringan untuk instansi Anda?</h2>
            <p class="mt-3 text-blue-100 max-w-xl mx-auto">Pak Wi terbuka untuk kolaborasi pengembangan aplikasi pendidikan maupun non-pendidikan, serta desain, konfigurasi, dan pengelolaan jaringan — sekolah, pemerintahan, perpustakaan, dan layanan publik.</p>
            <a href="{{ route('contact') }}" class="mt-6 inline-flex px-6 py-3 rounded-xl bg-white text-cosmic-900 font-bold shadow-lg hover:bg-blue-50 transition">Hubungi Pak Wi</a>
        </div>
    </div>
</section>
@endsection
