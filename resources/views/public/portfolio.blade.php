@extends('layouts.public')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Portofolio</p>
    <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Karya &amp; Proyek</h1>
    <p class="mt-2 text-slate-400 max-w-2xl">Karya dan proyek yang dibangun — dari aplikasi latihan soal dan game belajar, sampai sistem Satpol PP dan perpustakaan kota.</p>

    @if ($categories->count())
        <div class="mt-8 flex flex-wrap gap-2">
            <a href="{{ route('portfolio') }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $activeCategory ? 'glass text-slate-200' : 'bg-cyan-500 text-cosmic-950' }}">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('portfolio', ['kategori' => $cat]) }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $activeCategory === $cat ? 'bg-cyan-500 text-cosmic-950' : 'glass text-slate-200' }}">{{ $cat }}</a>
            @endforeach
        </div>
    @endif

    @if (! $activeCategory)
        @forelse ($grouped as $group => $groupProjects)
            <h2 class="mt-10 text-xl sm:text-2xl font-extrabold text-white">{{ $group }}</h2>
            <div class="mt-5 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($groupProjects as $project)
                    @include('partials.project-card', ['project' => $project])
                @endforeach
            </div>
        @empty
            <p class="mt-8 text-slate-400">Belum ada proyek.</p>
        @endforelse
    @else
        <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($projects as $project)
                @include('partials.project-card', ['project' => $project])
            @empty
                <p class="text-slate-400 col-span-full">Belum ada proyek pada kategori ini.</p>
            @endforelse
        </div>
    @endif
</div>
@endsection
