@extends('layouts.admin', ['title' => 'Proyek & Aplikasi'])

@section('content')
<div class="flex flex-wrap items-center gap-3 mb-6">
    <form method="GET" class="flex gap-2 flex-1 min-w-52">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul…" class="flex-1 rounded-xl bg-white/5 border border-white/10 px-4 py-2.5 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">
        <select name="kind" class="rounded-xl bg-cosmic-900 border border-white/10 px-3 py-2.5 text-white focus:outline-none" onchange="this.form.submit()">
            <option value="">Semua jenis</option>
            <option value="app" @selected(request('kind') === 'app')>Aplikasi</option>
            <option value="portfolio" @selected(request('kind') === 'portfolio')>Portofolio</option>
        </select>
    </form>
    <a href="{{ route('admin.projects.create') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-sm font-bold">+ Tambah</a>
</div>

<div class="glass-card overflow-x-auto">
    <table class="w-full text-sm min-w-[640px]">
        <thead>
            <tr class="text-left text-slate-400 border-b border-white/10">
                <th class="px-4 py-3">Judul</th>
                <th class="px-4 py-3">Jenis</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Publik</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse ($projects as $project)
                <tr>
                    <td class="px-4 py-3">
                        <span class="font-semibold text-white">{{ $project->title }}</span>
                        @if ($project->featured)<span class="ml-1 text-xs text-amber-400">★</span>@endif
                        <span class="block text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($project->description, 60) }}</span>
                    </td>
                    <td class="px-4 py-3">{{ $project->kind === 'app' ? 'Aplikasi' : 'Portofolio' }}</td>
                    <td class="px-4 py-3 text-slate-400">{{ $project->category ?? '—' }}</td>
                    <td class="px-4 py-3"><span class="text-xs px-2 py-1 rounded-full {{ $project->status_color }}">{{ $project->status_label }}</span></td>
                    <td class="px-4 py-3">{{ $project->is_public ? 'Ya' : 'Tidak' }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        @if ($project->url)<a href="{{ $project->url }}" target="_blank" class="text-cyan-300 hover:underline mr-3">Buka ↗</a>@endif
                        <a href="{{ route('admin.projects.edit', $project) }}" class="text-cyan-300 hover:underline mr-3">Edit</a>
                        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="inline" onsubmit="return confirm('Hapus {{ addslashes($project->title) }}?')">
                            @csrf @method('DELETE')
                            <button class="text-red-300 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada proyek/aplikasi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $projects->links() }}</div>
@endsection
