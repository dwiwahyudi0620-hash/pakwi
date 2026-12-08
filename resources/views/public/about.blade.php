@extends('layouts.public')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Tentang</p>
    <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Dwi Wahyudi, S.Kom., M.Pd.</h1>
    <p class="mt-2 text-slate-400 max-w-3xl">Guru Informatika &amp; Koding dan Kecerdasan Artifisial (KKA) di SMAN 2 Kota Mojokerto — mengajar sejak 2008.</p>

    {{-- Bio --}}
    <section class="mt-10 grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 glass-card p-6 sm:p-8">
            <h2 class="text-xl font-bold text-white mb-4">Bio</h2>
            <div class="prose prose-invert prose-slate max-w-none text-slate-300 leading-relaxed">
                {!! nl2br(e(setting('about_bio', 'Dwi Wahyudi adalah guru Informatika di SMAN 2 Kota Mojokerto. Selain mengajar, ia membangun aplikasi pendidikan, sistem monitoring sekolah, dan memimpin komunitas guru informatika di Kota Mojokerto dan Jawa Timur.')) ) !!}
            </div>
            <h3 class="text-lg font-bold text-white mt-8 mb-3">Peran &amp; Jabatan</h3>
            <ul class="space-y-2 text-slate-300">
                @forelse ($roles as $role)
                    <li class="flex gap-2"><span class="text-amber-400">▸</span><span>{{ trim($role) }}</span></li>
                @empty
                    <li class="text-slate-500">Peran belum diisi.</li>
                @endforelse
            </ul>
        </div>
        <div class="space-y-6">
            <div class="glass-card p-6">
                <h2 class="text-lg font-bold text-white mb-4">Keahlian</h2>
                <div class="flex flex-wrap gap-2">
                    @forelse ($skills as $skill)
                        <span class="px-3 py-1.5 rounded-full bg-cyan-500/10 border border-cyan-500/30 text-cyan-200 text-xs font-semibold">{{ $skill->name }}</span>
                    @empty
                        <p class="text-sm text-slate-500">Keahlian belum diisi.</p>
                    @endforelse
                </div>
            </div>
            <div class="glass-card p-6">
                <h2 class="text-lg font-bold text-white mb-4">Sertifikasi</h2>
                <ul class="space-y-3 text-sm">
                    @forelse ($certifications as $cert)
                        <li>
                            <p class="text-white font-semibold">{{ $cert->name }}</p>
                            <p class="text-slate-400">{{ $cert->issuer }}@if ($cert->year) · {{ $cert->year }}@endif</p>
                        </li>
                    @empty
                        <p class="text-slate-500">Sertifikasi belum diisi.</p>
                    @endforelse
                </ul>
            </div>
        </div>
    </section>

    {{-- Linimasa --}}
    <section class="mt-14">
        <h2 class="text-2xl font-extrabold text-white mb-6">Linimasa Perjalanan</h2>
        <ol class="relative border-l border-cyan-500/30 ml-3 space-y-8">
            @foreach ($timeline as $item)
                <li class="ml-6">
                    <span class="absolute -left-3 flex items-center justify-center w-6 h-6 rounded-full bg-cyan-500 ring-4 ring-cosmic-950 text-[10px] font-bold text-white">{{ substr($item->year, 2) }}</span>
                    <p class="text-xs font-mono text-cyan-300 tracking-widest">{{ $item->year }}</p>
                    <h3 class="mt-1 font-bold text-white">{{ $item->title }}</h3>
                    @if ($item->description)
                        <p class="mt-1 text-sm text-slate-400 leading-relaxed">{{ $item->description }}</p>
                    @endif
                </li>
            @endforeach
        </ol>
    </section>
</div>
@endsection
