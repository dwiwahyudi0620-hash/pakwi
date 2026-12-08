@extends('layouts.public')

@push('head')
<style>
    .news-body > div { margin-bottom: 1rem; }
    .news-body figure { margin: 1.5rem 0; }
    .news-body figure img { border-radius: 1rem; }
    .news-body figcaption { text-align: center; font-size: .875rem; color: #94a3b8; margin-top: .5rem; }
    .news-body img { max-width: 100%; height: auto; border-radius: 1rem; }
</style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <a href="{{ route('news') }}" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">← Semua berita</a>
    <article class="mt-6 glass-card p-6 sm:p-10">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            @if ($post->category)
                <span class="px-2.5 py-1 rounded-full bg-amber-500/15 text-amber-300 font-semibold">{{ $post->category }}</span>
            @endif
            <span class="text-slate-500">{{ $post->published_at?->format('d F Y') }} · {{ $post->author ?? 'Dwi Wahyudi' }}</span>
            @if ($post->ai_generated)
                <span class="px-2 py-0.5 rounded-full bg-violet-500/15 text-violet-300 font-semibold">Dibuat dengan bantuan AI</span>
            @endif
        </div>
        <h1 class="mt-4 text-3xl font-extrabold text-white leading-tight">{{ $post->title }}</h1>
        @if ($post->excerpt)
            <p class="mt-3 text-lg text-slate-300 leading-relaxed">{{ $post->excerpt }}</p>
        @endif
        @if ($post->cover_image)
            <img src="{{ $post->cover_image }}" alt="" class="mt-6 w-full rounded-2xl">
        @endif
        <div class="mt-6 prose prose-invert prose-slate max-w-none text-slate-300 leading-relaxed news-body">
            {!! $post->renderedBody() !!}
        </div>
        @if ($post->hashtags)
            <p class="mt-6 text-sm font-mono text-cyan-300">{{ $post->hashtags }}</p>
        @endif

        <div class="mt-8 pt-6 border-t border-white/10">
            <p class="text-sm font-bold text-white mb-3">Bagikan berita ini</p>
            <div class="flex flex-wrap gap-2">
                <a href="{{ $post->shareUrl('whatsapp') }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-xl glass text-sm font-semibold text-slate-200 hover:text-cyan-300">WhatsApp</a>
                <a href="{{ $post->shareUrl('facebook') }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-xl glass text-sm font-semibold text-slate-200 hover:text-cyan-300">Facebook</a>
                <a href="{{ $post->shareUrl('x') }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-xl glass text-sm font-semibold text-slate-200 hover:text-cyan-300">X</a>
            </div>
        </div>
    </article>

    @if ($related->count())
        <h2 class="mt-12 text-xl font-extrabold text-white">Berita terkait</h2>
        <div class="mt-5 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($related as $rel)
                @include('partials.post-card', ['post' => $rel])
            @endforeach
        </div>
    @endif
</div>
@endsection
