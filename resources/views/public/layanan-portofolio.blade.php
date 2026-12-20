@extends('layouts.public')

@section('content')
@php
    $layanan = config('layanan');
    $rupiah = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
@endphp

{{-- Hero --}}
<section class="relative overflow-hidden">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[42rem] h-[42rem] rounded-full bg-blue-600/20 blur-3xl" aria-hidden="true"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-16 sm:pt-20 sm:pb-20 relative text-center">
        <p class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-cyan-500 text-slate-950 text-sm font-extrabold tracking-wide uppercase">
            Jasa Dibuatkan
        </p>
        <p class="mt-3 inline-flex items-center gap-2 px-3 py-1 rounded-full glass text-xs font-semibold text-cyan-300 tracking-wide">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            {{ $layanan['hero']['badge'] }}
        </p>
        <h1 class="mt-6 text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-[1.05] tracking-tight">
            {{ $layanan['hero']['heading'] }}
        </h1>
        <p class="mt-5 text-lg sm:text-xl text-slate-300 leading-relaxed max-w-3xl mx-auto">{{ $layanan['hero']['subheading'] }}</p>
        <p class="mt-3 text-slate-400 max-w-2xl mx-auto">{{ $layanan['hero']['note'] }}</p>
        <p class="mt-4 text-slate-200 max-w-2xl mx-auto">
            Ini <strong class="text-white">Jasa Dibuatkan</strong>: website portofolio dibuatkan untuk Anda sampai online.
            Sekali bayar, tanpa langganan bulanan, termasuk domain dan hosting tahun pertama sesuai paket yang dipilih.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="#gratis" class="px-6 py-3 rounded-xl bg-amber-400 text-slate-900 font-bold shadow-lg hover:bg-amber-300 transition">Buat Sendiri Gratis</a>
            <a href="#paket" class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold shadow-glow hover:opacity-90 transition">Lihat Paket Jasa &amp; Harga</a>
            <a href="#pesan" class="px-6 py-3 rounded-xl glass text-white font-bold hover:bg-white/10 transition">Pesan / Konsultasi</a>
        </div>
        <p class="mt-4 text-sm text-slate-500">Jasa Dibuatkan mulai {{ $rupiah(collect($packages)->min('price')) }} sekali bayar, DP 50%, tanpa langganan bulanan.</p>
        <p class="mt-2 text-sm">
            <a href="https://pakwi.my.id/buat-portofolio/" class="text-amber-300 font-semibold hover:text-amber-200 hover:underline">Ingin buat sendiri? Lihat Platform Buat Sendiri (gratis) →</a>
        </p>
    </div>
</section>

{{-- Versi gratis Pakwi Portofolio (daftar sendiri) --}}
<section id="gratis" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 scroll-mt-24">
    <div class="rounded-3xl border border-amber-500/30 bg-amber-500/5 p-8 sm:p-10">
        <p class="inline-flex px-3 py-1 rounded-full bg-amber-500/15 text-amber-300 text-xs font-extrabold tracking-widest">{{ $layanan['free']['badge'] }}</p>
        <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-white">{{ $layanan['free']['title'] }}</h2>
        <p class="mt-3 text-slate-300 leading-relaxed max-w-3xl">{{ $layanan['free']['text'] }}</p>
        <div class="mt-6 grid lg:grid-cols-2 gap-8">
            <div>
                <ul class="space-y-3 text-sm text-slate-200">
                    @foreach ($layanan['free']['points'] as $point)
                        <li class="flex items-start gap-2 rounded-xl bg-white/5 border border-white/10 px-4 py-3">
                            <span class="text-emerald-400 mt-0.5" aria-hidden="true">✓</span><span>{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-4 text-sm text-slate-400 leading-relaxed">{{ $layanan['free']['note'] }}</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ $layanan['free']['cta_url'] }}" class="inline-flex px-6 py-3 rounded-xl bg-amber-400 text-slate-900 font-bold shadow-lg hover:bg-amber-300 transition">{{ $layanan['free']['cta_label'] }}</a>
                    <a href="{{ $layanan['free']['demo_url'] }}" class="inline-flex px-6 py-3 rounded-xl bg-white/10 border border-white/20 text-white font-bold hover:bg-white/20 transition">{{ $layanan['free']['demo_label'] }}</a>
                </div>
            </div>
            <div>
                <h3 class="font-bold text-white">{{ $layanan['free']['comparison_title'] }}</h3>
                <div class="mt-3 overflow-x-auto rounded-2xl border border-white/10">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="bg-white/10 text-slate-200">
                                <th class="px-4 py-3 font-bold">Fitur / batas gratis</th>
                                <th class="px-4 py-3 font-bold text-amber-300">Pakwi Gratis</th>
                                <th class="px-4 py-3 font-bold">Layanan sejenis (gratis)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($layanan['free']['comparison'] as $row)
                                <tr class="border-t border-white/10">
                                    <td class="px-4 py-2.5 text-slate-300">{{ $row['label'] }}</td>
                                    <td class="px-4 py-2.5 font-semibold text-white">{{ $row['pakwi'] }}</td>
                                    <td class="px-4 py-2.5 text-slate-400">{{ $row['other'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="mt-3 text-xs text-slate-500 leading-relaxed">{{ $layanan['free']['comparison_note'] }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Untuk siapa --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="mb-6">
        <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Untuk Siapa</p>
        <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">Dibuat khusus untuk pendidik</h2>
    </div>
    <div class="grid md:grid-cols-3 gap-5">
        @foreach ($layanan['audiences'] as $audience)
            <article class="glass-card p-6">
                <p class="text-3xl" aria-hidden="true">{{ $audience['icon'] }}</p>
                <h3 class="mt-3 text-lg font-bold text-white">{{ $audience['title'] }}</h3>
                <p class="mt-2 text-sm text-slate-400 leading-relaxed">{{ $audience['text'] }}</p>
            </article>
        @endforeach
    </div>
</section>

{{-- Fitur --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="mb-6">
        <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Fitur</p>
        <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">Yang bisa ditampilkan di website Anda</h2>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($layanan['features'] as $feature)
            <article class="glass-card p-5">
                <h3 class="font-bold text-white flex items-start gap-2">
                    <span class="text-emerald-400 mt-0.5" aria-hidden="true">✓</span>{{ $feature['title'] }}
                </h3>
                <p class="mt-1.5 text-sm text-slate-400 leading-relaxed pl-6">{{ $feature['text'] }}</p>
            </article>
        @endforeach
    </div>
</section>

{{-- Pilihan gaya --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="mb-6">
        <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Pilihan Gaya</p>
        <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">Tiga gaya tampilan, tinggal pilih</h2>
        <p class="mt-2 text-slate-400 max-w-2xl">Ilustrasi gaya di bawah ini contoh arah tampilan; warna dan isi akhir disesuaikan dengan karakter dan institusi Anda.</p>
    </div>
    <div class="grid md:grid-cols-3 gap-5">
        @foreach ($layanan['styles'] as $style)
            <article class="glass-card p-5">
                {{-- Mockup buatan sendiri (CSS murni) --}}
                <div class="rounded-2xl overflow-hidden border border-white/10" aria-hidden="true">
                    @if ($style['mock'] === 'akademik')
                        <div class="p-5 text-center" style="background:#f5f1e6">
                            <div class="mx-auto w-14 h-14 rounded-full flex items-center justify-center text-white font-serif text-xl" style="background:#0f2a4a">Dr</div>
                            <div class="mt-3 h-2.5 w-3/4 mx-auto rounded" style="background:#0f2a4a"></div>
                            <div class="mt-2 h-2 w-1/2 mx-auto rounded" style="background:#c9a227"></div>
                            <div class="mt-4 grid grid-cols-3 gap-2">
                                <div class="h-8 rounded" style="background:#e7dfc9"></div>
                                <div class="h-8 rounded" style="background:#e7dfc9"></div>
                                <div class="h-8 rounded" style="background:#e7dfc9"></div>
                            </div>
                            <div class="mt-3 space-y-1.5">
                                <div class="h-1.5 rounded bg-slate-300/70"></div>
                                <div class="h-1.5 w-5/6 mx-auto rounded bg-slate-300/70"></div>
                            </div>
                        </div>
                    @elseif ($style['mock'] === 'modern')
                        <div class="p-5" style="background:#f8fafc">
                            <div class="h-3 w-2/3 rounded" style="background:#0f172a"></div>
                            <div class="mt-2 h-3 w-1/2 rounded" style="background:#0ea5e9"></div>
                            <div class="mt-4 space-y-1.5">
                                <div class="h-1.5 rounded bg-slate-300"></div>
                                <div class="h-1.5 w-4/5 rounded bg-slate-300"></div>
                                <div class="h-1.5 w-3/5 rounded bg-slate-300"></div>
                            </div>
                            <div class="mt-4 flex gap-2">
                                <div class="h-7 w-20 rounded-lg" style="background:#0ea5e9"></div>
                                <div class="h-7 w-20 rounded-lg border-2" style="border-color:#cbd5e1"></div>
                            </div>
                            <div class="mt-4 grid grid-cols-2 gap-2">
                                <div class="h-10 rounded-lg bg-white shadow-sm"></div>
                                <div class="h-10 rounded-lg bg-white shadow-sm"></div>
                            </div>
                        </div>
                    @else
                        <div class="p-5" style="background:linear-gradient(135deg,#7c3aed,#db2777)">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white font-extrabold" style="background:#f59e0b">G</div>
                                <div class="flex-1">
                                    <div class="h-2.5 w-3/4 rounded bg-white/90"></div>
                                    <div class="mt-2 h-2 w-1/2 rounded bg-white/60"></div>
                                </div>
                            </div>
                            <div class="mt-4 grid grid-cols-3 gap-2">
                                <div class="h-12 rounded-xl bg-white/20"></div>
                                <div class="h-12 rounded-xl" style="background:#f59e0b"></div>
                                <div class="h-12 rounded-xl bg-white/20"></div>
                            </div>
                            <div class="mt-3 h-7 w-24 rounded-full bg-white"></div>
                        </div>
                    @endif
                </div>
                <h3 class="mt-4 text-lg font-bold text-white">{{ $style['name'] }}</h3>
                <p class="mt-1.5 text-sm text-slate-400 leading-relaxed">{{ $style['desc'] }}</p>
                <div class="mt-3 flex gap-1.5" aria-hidden="true">
                    @foreach ($style['palette'] as $color)
                        <span class="w-6 h-6 rounded-full border border-white/20" style="background:{{ $color }}"></span>
                    @endforeach
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- Paket harga --}}
<section id="paket" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 scroll-mt-24">
    <div class="mb-6 text-center">
        <p class="inline-flex px-4 py-1.5 rounded-full bg-cyan-500 text-slate-950 text-sm font-extrabold tracking-wide uppercase">Jasa Dibuatkan</p>
        <p class="mt-3 text-xs font-mono tracking-widest text-cyan-300 uppercase">Paket &amp; Harga</p>
        <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">Dibuatkan untuk Anda — sekali bayar, tanpa langganan bulanan</h2>
        <p class="mt-2 text-slate-400 max-w-2xl mx-auto">Anda cukup mengirim CV dan foto; website disusunkan sampai online, termasuk domain dan hosting tahun pertama sesuai paket. DP 50% saat pengerjaan dimulai, pelunasan saat website siap online. Perpanjangan domain + hosting mulai tahun kedua mulai Rp250.000/tahun.</p>
        <p class="mt-3 text-sm">
            <a href="https://pakwi.my.id/buat-portofolio/" class="text-amber-300 font-semibold hover:text-amber-200 hover:underline">Ingin buat sendiri? Lihat Platform Buat Sendiri (gratis) →</a>
        </p>
    </div>
    <div class="grid lg:grid-cols-3 gap-5 items-stretch">
        @foreach ($packages as $package)
            <article class="glass-card p-6 flex flex-col {{ $package['featured'] ? 'border border-cyan-500/40 relative pt-10' : '' }}">
                @if ($package['featured'])
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 px-3 py-1 rounded-full bg-cyan-500 text-slate-950 text-xs font-extrabold uppercase tracking-wide">Paling Seimbang</span>
                @endif
                <h3 class="text-lg font-bold text-white">{{ $package['name'] }}</h3>
                <p class="mt-1 text-sm text-slate-400">{{ $package['tagline'] }}</p>
                <p class="mt-5">
                    <span class="text-3xl sm:text-4xl font-extrabold text-white">{{ $rupiah($package['price']) }}</span>
                    <span class="text-sm text-slate-400">/ {{ $package['period'] }}</span>
                </p>
                <ul class="mt-5 space-y-2.5 text-sm text-slate-300 flex-1">
                    @foreach ($package['features'] as $item)
                        <li class="flex items-start gap-2"><span class="text-emerald-400 mt-0.5" aria-hidden="true">✓</span><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
                <p class="mt-5 text-xs text-slate-500 leading-relaxed">{{ $package['not_included'] }}</p>
                <a href="{{ route('layanan.portofolio', ['paket' => $package['slug']]) }}#pesan" class="mt-5 text-center px-5 py-3 rounded-xl font-bold transition {{ $package['featured'] ? 'bg-gradient-to-r from-blue-600 to-cyan-500 text-white shadow-glow hover:opacity-90' : 'glass text-white hover:bg-white/10' }}">
                    Pesan Paket {{ $package['name'] }}
                </a>
            </article>
        @endforeach
    </div>

    {{-- Tambahan opsional --}}
    <div class="mt-8 glass-card p-6">
        <h3 class="font-bold text-white">Tambahan opsional</h3>
        <ul class="mt-3 grid sm:grid-cols-3 gap-4 text-sm">
            @foreach ($addons as $addon)
                <li class="rounded-xl bg-white/5 border border-white/10 p-4">
                    <p class="font-semibold text-slate-200">{{ $addon['name'] }}</p>
                    <p class="mt-1 text-cyan-300 font-bold">+{{ $rupiah($addon['price']) }}</p>
                    <p class="mt-1 text-slate-400">{{ $addon['note'] }}</p>
                </li>
            @endforeach
        </ul>
        <ul class="mt-5 space-y-1.5 text-sm text-slate-400">
            @foreach ($layanan['terms'] as $term)
                <li class="flex items-start gap-2"><span class="text-cyan-300 mt-0.5" aria-hidden="true">•</span><span>{{ $term }}</span></li>
            @endforeach
        </ul>
    </div>
</section>

{{-- Cara memesan --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="mb-6">
        <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Cara Memesan</p>
        <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">Empat langkah sederhana</h2>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach ([
            ['1', 'Konsultasi', 'Ceritakan kebutuhan Anda lewat formulir kontak; paket dan gaya yang cocok dibantu pilihkan.'],
            ['2', 'Kirim materi', 'Kirim CV, 2–3 foto, dan tautan karya atau publikasi Anda.'],
            ['3', 'Pengerjaan', 'Website disusun dan ditunjukkan untuk Anda periksa; revisi selama pengerjaan termasuk.'],
            ['4', 'Online & serah terima', 'Pelunasan saat website online, domain atas nama Anda, plus panduan pengelolaan.'],
        ] as [$step, $stepTitle, $stepText])
            <article class="glass-card p-6">
                <p class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center font-extrabold text-white">{{ $step }}</p>
                <h3 class="mt-4 font-bold text-white">{{ $stepTitle }}</h3>
                <p class="mt-1.5 text-sm text-slate-400 leading-relaxed">{{ $stepText }}</p>
            </article>
        @endforeach
    </div>
</section>

{{-- Platform mandiri Pakwi Portofolio (sudah live) --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="rounded-3xl border border-amber-500/30 bg-amber-500/5 p-8 sm:p-10 grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <p class="inline-flex px-3 py-1 rounded-full bg-amber-500/15 text-amber-300 text-xs font-extrabold tracking-widest">{{ $layanan['roadmap']['badge'] }}</p>
            <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-white">{{ $layanan['roadmap']['title'] }}</h2>
            <p class="mt-3 text-slate-300 leading-relaxed">{{ $layanan['roadmap']['text'] }}</p>
            <p class="mt-3 text-sm text-slate-400 leading-relaxed">{{ $layanan['roadmap']['note'] }}</p>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="{{ $layanan['roadmap']['cta_url'] }}" class="inline-flex px-6 py-3 rounded-xl bg-amber-400 text-slate-900 font-bold shadow-lg hover:bg-amber-300 transition">{{ $layanan['roadmap']['cta_label'] }}</a>
                <a href="{{ $layanan['roadmap']['demo_url'] }}" class="inline-flex px-6 py-3 rounded-xl bg-white/10 border border-white/20 text-white font-bold hover:bg-white/20 transition">{{ $layanan['roadmap']['demo_label'] }}</a>
            </div>
        </div>
        <ul class="space-y-3 text-sm text-slate-200 self-center">
            @foreach ($layanan['roadmap']['points'] as $point)
                <li class="flex items-start gap-2 rounded-xl bg-white/5 border border-white/10 px-4 py-3">
                    <span class="text-amber-300 mt-0.5" aria-hidden="true">◆</span><span>{{ $point }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- Formulir pemesanan / konsultasi Jasa Dibuatkan --}}
<section id="pesan" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 scroll-mt-24">
    <div class="glass-card p-6 sm:p-8">
        <p class="inline-flex px-3 py-1 rounded-full bg-cyan-500/15 text-cyan-300 text-xs font-extrabold tracking-widest uppercase">Jasa Dibuatkan</p>
        <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-white">Formulir Pemesanan / Konsultasi</h2>
        <p class="mt-2 text-slate-400 leading-relaxed">
            Isi formulir ini untuk memesan paket Jasa Dibuatkan atau berkonsultasi terlebih dahulu.
            Pesanan Anda tersimpan dan akan dihubungi melalui email atau nomor WhatsApp yang Anda cantumkan.
            Pembayaran dilakukan setelah konsultasi: DP 50% saat pengerjaan dimulai, pelunasan saat website siap online.
        </p>

        @if (session('jasa_success'))
            <div class="mt-5 rounded-xl border border-emerald-500/40 bg-emerald-500/10 text-emerald-200 px-4 py-3 text-sm">{{ session('jasa_success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-500/40 bg-red-500/10 text-red-200 px-4 py-3 text-sm">
                Mohon periksa isian: {{ implode(' ', $errors->all()) }}
            </div>
        @endif

        <form method="POST" action="{{ route('layanan.pesan') }}" class="mt-6 space-y-5">
            @csrf
            <div class="hidden">
                <label>Website <input type="text" name="website" value=""></label>
            </div>
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label for="jasa-name" class="block text-sm font-semibold text-slate-200 mb-1.5">Nama lengkap</label>
                    <input id="jasa-name" name="name" required maxlength="100" value="{{ old('name') }}" placeholder="Nama Anda"
                           class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label for="jasa-contact" class="block text-sm font-semibold text-slate-200 mb-1.5">Email / nomor WhatsApp</label>
                    <input id="jasa-contact" name="contact" required maxlength="100" value="{{ old('contact') }}" placeholder="Untuk dihubungi kembali"
                           class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">
                </div>
            </div>
            <div>
                <label for="jasa-package" class="block text-sm font-semibold text-slate-200 mb-1.5">Paket Jasa Dibuatkan</label>
                <select id="jasa-package" name="package" required
                        class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                    <option value="" class="bg-slate-900">— Pilih paket —</option>
                    @foreach ($packages as $package)
                        <option value="{{ $package['slug'] }}" @selected($selectedPackage === $package['slug']) class="bg-slate-900">
                            {{ $package['name'] }} — {{ $rupiah($package['price']) }} sekali bayar
                        </option>
                    @endforeach
                    <option value="konsultasi" @selected($selectedPackage === 'konsultasi') class="bg-slate-900">Belum tahu, konsultasi dulu</option>
                </select>
            </div>
            <fieldset>
                <legend class="text-sm font-semibold text-slate-200 mb-2">Tambahan opsional <span class="text-slate-500 font-normal">(boleh dikosongkan)</span></legend>
                <div class="grid sm:grid-cols-3 gap-3">
                    @foreach ($addons as $addon)
                        <label class="flex items-start gap-2.5 rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-sm text-slate-200 cursor-pointer hover:bg-white/10">
                            <input type="checkbox" name="addons[]" value="{{ $addon['slug'] }}"
                                   @checked(in_array($addon['slug'], old('addons', []), true))
                                   class="mt-0.5 rounded border-white/20 bg-white/5 text-cyan-500 focus:ring-cyan-400">
                            <span>{{ $addon['name'] }}<br><span class="text-cyan-300 font-bold">+{{ $rupiah($addon['price']) }}</span></span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
            <div>
                <label for="jasa-message" class="block text-sm font-semibold text-slate-200 mb-1.5">Pesan / kebutuhan <span class="text-slate-500 font-normal">(opsional)</span></label>
                <textarea id="jasa-message" name="message" rows="4" maxlength="2000" placeholder="Ceritakan kebutuhan Anda, misalnya institusi, gaya tampilan yang disukai, atau pertanyaan."
                          class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold shadow-glow hover:opacity-90 transition">Kirim Pesanan</button>
            <p class="text-sm text-slate-500">
                Ingin membuat sendiri tanpa biaya jasa?
                <a href="https://pakwi.my.id/buat-portofolio/" class="text-amber-300 font-semibold hover:underline">Lihat Platform Buat Sendiri (gratis) →</a>
            </p>
        </form>
    </div>
</section>

{{-- FAQ --}}
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="mb-6 text-center">
        <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Tanya Jawab</p>
        <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">Pertanyaan yang sering diajukan</h2>
    </div>
    <div class="space-y-3">
        @foreach ($layanan['faqs'] as $faq)
            <details class="glass-card p-5 group">
                <summary class="font-bold text-white cursor-pointer list-none flex items-center justify-between gap-4">
                    {{ $faq['q'] }}
                    <span class="text-cyan-300 shrink-0 transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="mt-3 text-sm text-slate-400 leading-relaxed">{{ $faq['a'] }}</p>
            </details>
        @endforeach
    </div>
</section>

{{-- CTA --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-4">
    <div class="rounded-3xl bg-gradient-to-r from-blue-700 via-cosmic-800 to-cyan-700 p-8 sm:p-12 text-center relative overflow-hidden">
        <div class="absolute inset-0 cosmic-grid opacity-40" aria-hidden="true"></div>
        <div class="relative">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Siap punya satu tautan profesional untuk profil Anda?</h2>
            <p class="mt-3 text-blue-100 max-w-xl mx-auto">Konsultasi dulu tidak apa-apa — ceritakan kebutuhan Anda, nanti dibantu pilihkan paket dan gaya yang paling sesuai.</p>
            <a href="#pesan" class="mt-6 inline-flex px-6 py-3 rounded-xl bg-white text-cosmic-900 font-bold shadow-lg hover:bg-blue-50 transition">Pesan / Konsultasi Jasa Dibuatkan</a>
        </div>
    </div>
</section>
@endsection
