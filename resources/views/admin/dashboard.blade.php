@extends('layouts.admin', ['title' => 'Dashboard'])

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="glass-card p-5"><p class="text-sm text-slate-400">Berita terbit</p><p class="mt-1 text-3xl font-extrabold text-white">{{ $counts['published'] }}</p><p class="text-xs text-slate-500 mt-1">dari {{ $counts['posts'] }} total berita</p></div>
    <div class="glass-card p-5"><p class="text-sm text-slate-400">Draf berita</p><p class="mt-1 text-3xl font-extrabold text-amber-400">{{ $counts['drafts'] }}</p><p class="text-xs text-slate-500 mt-1">menunggu review &amp; terbit</p></div>
    <div class="glass-card p-5"><p class="text-sm text-slate-400">Proyek &amp; aplikasi</p><p class="mt-1 text-3xl font-extrabold text-white">{{ $counts['projects'] }}</p><p class="text-xs text-slate-500 mt-1">{{ $counts['apps'] }} aplikasi · {{ $counts['projects'] - $counts['apps'] }} portofolio</p></div>
    <div class="glass-card p-5"><p class="text-sm text-slate-400">Pesan masuk</p><p class="mt-1 text-3xl font-extrabold text-white">{{ $counts['messages'] }}</p><p class="text-xs text-slate-500 mt-1">{{ $counts['unreadMessages'] }} belum dibaca</p></div>
</div>

<div class="mt-6 grid lg:grid-cols-2 gap-6">
    <div class="glass-card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-white">Berita terbaru</h2>
            <a href="{{ route('admin.posts.index') }}" class="text-sm font-semibold text-cyan-300">Semua →</a>
        </div>
        <ul class="divide-y divide-white/5">
            @forelse ($latestPosts as $post)
                <li class="py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold text-white hover:text-cyan-300 truncate block">{{ $post->title }}</a>
                        <p class="text-xs text-slate-500">{{ $post->created_at->format('d M Y') }} · {{ $post->status }}</p>
                    </div>
                    <span class="shrink-0 text-xs px-2 py-1 rounded-full {{ $post->status === 'published' ? 'bg-emerald-500/15 text-emerald-300' : 'bg-amber-500/15 text-amber-300' }}">{{ $post->status }}</span>
                </li>
            @empty
                <li class="py-3 text-sm text-slate-500">Belum ada berita.</li>
            @endforelse
        </ul>
    </div>
    <div class="glass-card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-white">Pesan masuk terbaru</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-sm font-semibold text-cyan-300">Semua →</a>
        </div>
        <ul class="divide-y divide-white/5">
            @forelse ($latestMessages as $msg)
                <li class="py-3">
                    <a href="{{ route('admin.messages.show', $msg) }}" class="font-semibold text-white hover:text-cyan-300">{{ $msg->name }}</a>
                    <p class="text-sm text-slate-400 truncate">{{ $msg->message }}</p>
                    <p class="text-xs text-slate-500">{{ $msg->created_at->format('d M Y H:i') }} · {{ $msg->is_read ? 'dibaca' : 'belum dibaca' }}</p>
                </li>
            @empty
                <li class="py-3 text-sm text-slate-500">Belum ada pesan.</li>
            @endforelse
        </ul>
    </div>
</div>

<div class="mt-6 glass-card p-6">
    <h2 class="font-bold text-white mb-3">Jalan pintas</h2>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.posts.create') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-sm font-bold">+ Berita baru</a>
        <a href="{{ route('admin.ai.index') }}" class="px-4 py-2.5 rounded-xl glass text-sm font-semibold text-slate-200">Buat draf dengan AI</a>
        <a href="{{ route('admin.projects.create') }}" class="px-4 py-2.5 rounded-xl glass text-sm font-semibold text-slate-200">+ Proyek / aplikasi baru</a>
        <a href="{{ route('admin.settings.index') }}" class="px-4 py-2.5 rounded-xl glass text-sm font-semibold text-slate-200">Pengaturan situs</a>
    </div>
</div>
@endsection
