@extends('layouts.public')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Portofolio</p>
    <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Karya &amp; Proyek</h1>
    <p class="mt-2 text-slate-400 max-w-2xl">Proyek pendidikan dan sistem yang dibangun — dari aplikasi latihan soal sampai sistem monitoring sekolah.</p>

    @if ($categories->count())
        <div class="mt-8 flex flex-wrap gap-2">
            <a href="{{ route('portfolio') }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $activeCategory ? 'glass text-slate-200' : 'bg-cyan-500 text-cosmic-950' }}">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('portfolio', ['kategori' => $cat]) }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $activeCategory === $cat ? 'bg-cyan-500 text-cosmic-950' : 'glass text-slate-200' }}">{{ $cat }}</a>
            @endforeach
        </div>
    @endif

    <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($projects as $project)
            @include('partials.project-card', ['project' => $project])
        @empty
            <p class="text-slate-400 col-span-full">Belum ada proyek pada kategori ini.</p>
        @endforelse
    </div>
</div>
@endsection
