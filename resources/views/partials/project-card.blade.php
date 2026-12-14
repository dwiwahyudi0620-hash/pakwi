@php /** @var \App\Models\Project $project */ @endphp
<article class="glass-card overflow-hidden flex flex-col hover:border-cyan-500/50 transition group">
    @if ($project->imageUrl())
        @if ($project->url)
            <a href="{{ $project->url }}" target="_blank" rel="noopener" class="block overflow-hidden" aria-label="Buka {{ $project->title }}">
                <img src="{{ $project->imageUrl() }}" alt="Tangkapan layar {{ $project->title }}" loading="lazy" class="w-full aspect-[16/10] object-cover object-top group-hover:scale-[1.03] transition duration-300">
            </a>
        @elseif ($project->kind === 'portfolio')
            <a href="{{ route('portfolio.show', $project->slug) }}" class="block overflow-hidden" aria-label="Detail {{ $project->title }}">
                <img src="{{ $project->imageUrl() }}" alt="Ilustrasi {{ $project->title }}" loading="lazy" class="w-full aspect-[16/10] object-cover object-top group-hover:scale-[1.03] transition duration-300">
            </a>
        @else
            <img src="{{ $project->imageUrl() }}" alt="Ilustrasi {{ $project->title }}" loading="lazy" class="w-full aspect-[16/10] object-cover object-top">
        @endif
    @endif
    <div class="p-6 flex flex-col flex-1">
        <div class="flex items-start justify-between gap-3">
            <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600/30 to-cyan-500/30 border border-cyan-500/20 flex items-center justify-center text-cyan-300">
                @include('partials.app-icon', ['icon' => $project->icon ?? 'code', 'class' => 'w-6 h-6'])
            </span>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $project->status_color }} border border-current/20">{{ $project->status_label }}</span>
        </div>
        <h3 class="mt-4 text-lg font-bold text-white group-hover:text-cyan-300 transition">{{ $project->title }}</h3>
        @if ($project->category)
            <p class="text-xs font-mono text-amber-400/90 tracking-wide mt-1">{{ $project->category }}@if ($project->year) &middot; {{ $project->year }}@endif</p>
        @endif
        <p class="mt-2 text-sm text-slate-400 leading-relaxed flex-1">{{ $project->description }}</p>
        <div class="mt-5 flex items-center gap-2">
            @if ($project->url)
                <a href="{{ $project->url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-sm font-bold hover:opacity-90 transition">Buka Aplikasi &#8599;</a>
            @endif
            @if ($project->kind === 'portfolio')
                <a href="{{ route('portfolio.show', $project->slug) }}" class="inline-flex px-4 py-2 rounded-xl glass text-sm font-semibold text-slate-200 hover:text-cyan-300 transition">Detail</a>
            @endif
            @if ($project->repo_url)
                <a href="{{ $project->repo_url }}" target="_blank" rel="noopener" class="inline-flex px-3 py-2 rounded-xl glass text-sm font-semibold text-slate-300 hover:text-white transition">Repo</a>
            @endif
        </div>
    </div>
</article>
