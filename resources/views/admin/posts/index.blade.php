@extends('layouts.admin', ['title' => 'Berita'])

@section('content')
<div class="flex flex-wrap items-center gap-3 mb-6">
    <form method="GET" class="flex gap-2 flex-1 min-w-52">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul…" class="flex-1 rounded-xl bg-white/5 border border-white/10 px-4 py-2.5 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">
        <select name="status" class="rounded-xl bg-cosmic-900 border border-white/10 px-3 py-2.5 text-white focus:outline-none" onchange="this.form.submit()">
            <option value="">Semua status</option>
            <option value="draft" @selected(request('status') === 'draft')>Draf</option>
            <option value="published" @selected(request('status') === 'published')>Terbit</option>
            <option value="scheduled" @selected(request('status') === 'scheduled')>Terjadwal</option>
        </select>
    </form>
    <a href="{{ route('admin.ai.index') }}" class="px-4 py-2.5 rounded-xl glass text-sm font-semibold text-slate-200">Buat draf dengan AI</a>
    <a href="{{ route('admin.posts.create') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-sm font-bold">+ Berita baru</a>
</div>

<div class="glass-card overflow-x-auto">
    <table class="w-full text-sm min-w-[640px]">
        <thead>
            <tr class="text-left text-slate-400 border-b border-white/10">
                <th class="px-4 py-3">Judul</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Terbit</th>
                <th class="px-4 py-3">Berbagi</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse ($posts as $post)
                <tr>
                    <td class="px-4 py-3">
                        <span class="font-semibold text-white">{{ $post->title }}</span>
                        @if ($post->ai_generated)<span class="ml-1 text-xs px-1.5 py-0.5 rounded bg-violet-500/15 text-violet-300">AI</span>@endif
                        <span class="block text-xs text-slate-500">{{ $post->category ?? '—' }}</span>
                    </td>
                    <td class="px-4 py-3"><span class="text-xs px-2 py-1 rounded-full {{ $post->status === 'published' ? 'bg-emerald-500/15 text-emerald-300' : ($post->status === 'scheduled' ? 'bg-blue-500/15 text-blue-300' : 'bg-amber-500/15 text-amber-300') }}">{{ $post->status }}</span></td>
                    <td class="px-4 py-3 text-slate-400">{{ $post->published_at?->format('d M Y') ?? '—' }}</td>
                    <td class="px-4 py-3 text-slate-400">{{ $post->shares->where('status', 'dibagikan')->count() }}/{{ $post->shares->count() }} dibagikan</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        @if ($post->status === 'published')
                            <a href="{{ route('news.show', $post->slug) }}" target="_blank" class="text-cyan-300 hover:underline mr-3">Lihat ↗</a>
                            <form method="POST" action="{{ route('admin.posts.unpublish', $post) }}" class="inline">@csrf<button class="text-amber-300 hover:underline mr-3">Jadi draf</button></form>
                        @else
                            <form method="POST" action="{{ route('admin.posts.publish', $post) }}" class="inline">@csrf<button class="text-emerald-300 hover:underline mr-3">Terbitkan</button></form>
                        @endif
                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-cyan-300 hover:underline mr-3">Edit</a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-300 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada berita.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $posts->links() }}</div>
@endsection
