@extends('layouts.public')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Aplikasi</p>
    <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Direktori Aplikasi</h1>
    <p class="mt-2 text-slate-400 max-w-2xl">Semua aplikasi yang dibangun Pak Wi — pendidikan, pemerintahan, dan layanan publik. Klik untuk membuka.</p>

    <form method="GET" action="{{ route('apps') }}" class="mt-8 flex flex-col sm:flex-row gap-3">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari aplikasi…" class="flex-1 rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">
        <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold hover:opacity-90 transition">Cari</button>
    </form>

    @if ($categories->count())
        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('apps') }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $activeCategory ? 'glass text-slate-200' : 'bg-cyan-500 text-cosmic-950' }}">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('apps', ['kategori' => $cat]) }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $activeCategory === $cat ? 'bg-cyan-500 text-cosmic-950' : 'glass text-slate-200' }}">{{ $cat }}</a>
            @endforeach
        </div>
    @endif

    @if (! $activeCategory && ! $q)
        @forelse ($grouped as $group => $groupApps)
            <h2 class="mt-10 text-xl sm:text-2xl font-extrabold text-white">{{ $group }}</h2>
            <div class="mt-5 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($groupApps as $app)
                    @include('partials.project-card', ['project' => $app])
                @endforeach
            </div>
        @empty
            <p class="mt-8 text-slate-400">Belum ada aplikasi.</p>
        @endforelse
    @else
        <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($apps as $app)
                @include('partials.project-card', ['project' => $app])
            @empty
                <p class="text-slate-400 col-span-full">Tidak ada aplikasi yang cocok dengan pencarian.</p>
            @endforelse
        </div>
    @endif
</div>
@endsection
