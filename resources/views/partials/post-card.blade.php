@php /** @var \App\Models\Post $post */ @endphp
<article class="glass-card flex flex-col hover:border-cyan-500/50 transition group overflow-hidden">
    @if ($post->cover_image)
        <a href="{{ route('news.show', $post->slug) }}" class="block">
            <img src="{{ $post->cover_image }}" alt="" class="w-full aspect-[16/9] object-cover">
        </a>
    @endif
    <div class="p-6 flex flex-col flex-1">
        <div class="flex items-center gap-2 text-xs">
            @if ($post->category)
                <span class="px-2.5 py-1 rounded-full bg-amber-500/15 text-amber-300 font-semibold">{{ $post->category }}</span>
            @endif
            <span class="text-slate-500">{{ $post->published_at?->format('d M Y') }}</span>
            @if ($post->ai_generated)
                <span class="px-2 py-0.5 rounded-full bg-violet-500/15 text-violet-300 font-semibold">AI</span>
            @endif
        </div>
        <h3 class="mt-3 text-lg font-bold text-white group-hover:text-cyan-300 transition leading-snug">
            <a href="{{ route('news.show', $post->slug) }}">{{ $post->title }}</a>
        </h3>
        <p class="mt-2 text-sm text-slate-400 leading-relaxed flex-1">{{ $post->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($post->body), 140) }}</p>
        <a href="{{ route('news.show', $post->slug) }}" class="mt-4 text-sm font-semibold text-cyan-300 hover:text-cyan-200">Baca selengkapnya →</a>
    </div>
</article>
