@extends('layouts.public')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Berkas</p>
    <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Berkas &amp; Unduhan</h1>
    <p class="mt-2 text-slate-400 max-w-2xl">Berkas yang dibagikan Pak Wi — aplikasi, dokumen, dan media. Klik unduh untuk menyimpan.</p>

    <form method="GET" action="{{ route('files.index') }}" class="mt-8 flex flex-col sm:flex-row gap-3">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari berkas…" class="flex-1 rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">
        <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold hover:opacity-90 transition">Cari</button>
    </form>

    @if ($categories->count())
        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('files.index') }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $activeCategory ? 'glass text-slate-200' : 'bg-cyan-500 text-cosmic-950' }}">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('files.index', ['kategori' => $cat]) }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $activeCategory === $cat ? 'bg-cyan-500 text-cosmic-950' : 'glass text-slate-200' }}">{{ $cat }}</a>
            @endforeach
        </div>
    @endif

    <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($files as $file)
            <article class="glass-card p-6 flex flex-col">
                <div class="flex items-start justify-between gap-3">
                    <span class="px-2.5 py-1 rounded-full bg-cyan-500/15 text-cyan-300 text-xs font-bold uppercase tracking-wide">{{ $file->extension() ?: 'berkas' }}</span>
                    @if ($file->category)
                        <span class="text-xs text-slate-400">{{ $file->category }}</span>
                    @endif
                </div>
                <h2 class="mt-4 text-lg font-bold text-white leading-snug">{{ $file->title }}</h2>
                @if ($file->description)
                    <p class="mt-2 text-sm text-slate-400 leading-relaxed flex-1">{{ $file->description }}</p>
                @else
                    <p class="flex-1"></p>
                @endif
                <p class="mt-4 text-xs text-slate-500">{{ $file->humanSize() }} · {{ number_format($file->download_count, 0, ',', '.') }}× diunduh · {{ $file->created_at->format('d M Y') }}</p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ $file->downloadUrl() }}" class="flex-1 text-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-sm font-bold hover:opacity-90 transition">Unduh</a>
                    <button type="button" onclick="copyFileLink('{{ $file->downloadUrl() }}', this)" class="px-4 py-2.5 rounded-xl glass text-sm font-semibold text-slate-200 hover:bg-white/10 transition">Salin tautan</button>
                </div>
            </article>
        @empty
            <p class="text-slate-400 col-span-full">Belum ada berkas yang dibagikan.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $files->links() }}</div>
</div>

<script>
function copyFileLink(url, btn) {
    const done = () => { const t = btn.textContent; btn.textContent = 'Tersalin ✓'; setTimeout(() => btn.textContent = t, 2000); };
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(done).catch(() => { prompt('Salin tautan ini:', url); });
    } else {
        prompt('Salin tautan ini:', url);
    }
}
</script>
@endsection
