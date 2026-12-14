@extends('layouts.public')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <a href="{{ route('portfolio') }}" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">← Kembali ke Portofolio</a>
    <div class="mt-6 glass-card p-6 sm:p-10">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            @if ($project->category)
                <span class="px-2.5 py-1 rounded-full bg-amber-500/15 text-amber-300 font-semibold">{{ $project->category }}</span>
            @endif
            <span class="px-2.5 py-1 rounded-full {{ $project->status_color }} font-semibold">{{ $project->status_label }}</span>
            @if ($project->year)
                <span class="text-slate-500">{{ $project->year }}</span>
            @endif
        </div>
        <h1 class="mt-4 text-3xl font-extrabold text-white">{{ $project->title }}</h1>
        @if ($project->imageUrl())
            <img src="{{ $project->imageUrl() }}" alt="Tangkapan layar {{ $project->title }}" class="mt-6 w-full rounded-2xl border border-white/10 object-cover object-top">
        @endif
        <p class="mt-3 text-slate-300 leading-relaxed text-lg">{{ $project->description }}</p>

        @if ($project->body)
            <div class="mt-6 prose prose-invert prose-slate max-w-none text-slate-300 leading-relaxed">{!! nl2br(e($project->body)) !!}</div>
        @endif

        <dl class="mt-8 grid sm:grid-cols-3 gap-4 text-sm">
            @if ($project->role)
                <div class="rounded-xl bg-white/5 p-4"><dt class="text-slate-400">Peran</dt><dd class="mt-1 font-semibold text-white">{{ $project->role }}</dd></div>
            @endif
            @if ($project->tech)
                <div class="rounded-xl bg-white/5 p-4"><dt class="text-slate-400">Teknologi</dt><dd class="mt-1 font-semibold text-white">{{ $project->tech }}</dd></div>
            @endif
            @if ($project->impact)
                <div class="rounded-xl bg-white/5 p-4"><dt class="text-slate-400">Dampak</dt><dd class="mt-1 font-semibold text-white">{{ $project->impact }}</dd></div>
            @endif
        </dl>

        <div class="mt-8 flex flex-wrap gap-3">
            @if ($project->url)
                <a href="{{ $project->url }}" target="_blank" rel="noopener" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold hover:opacity-90 transition">Kunjungi ↗</a>
            @endif
            @if ($project->repo_url)
                <a href="{{ $project->repo_url }}" target="_blank" rel="noopener" class="px-5 py-2.5 rounded-xl glass font-semibold text-slate-200 hover:text-white transition">Repositori</a>
            @endif
        </div>
    </div>

    @if ($related->count())
        <h2 class="mt-12 text-xl font-extrabold text-white">Proyek terkait</h2>
        <div class="mt-5 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($related as $rel)
                @include('partials.project-card', ['project' => $rel])
            @endforeach
        </div>
    @endif
</div>
@endsection
