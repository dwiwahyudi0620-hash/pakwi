@extends('layouts.admin', ['title' => 'Berkas'])

@section('content')
<div class="flex flex-wrap items-center gap-3 mb-6">
    <form method="GET" class="flex gap-2 flex-1 min-w-52">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul…" class="flex-1 rounded-xl bg-white/5 border border-white/10 px-4 py-2.5 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">
        <select name="category" class="rounded-xl bg-cosmic-900 border border-white/10 px-3 py-2.5 text-white focus:outline-none" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <select name="visible" class="rounded-xl bg-cosmic-900 border border-white/10 px-3 py-2.5 text-white focus:outline-none" onchange="this.form.submit()">
            <option value="">Tampil: semua</option>
            <option value="1" @selected(request('visible') === '1')>Di frontpage</option>
            <option value="0" @selected(request('visible') === '0')>Tidak tampil</option>
        </select>
    </form>
    <a href="{{ route('admin.files.create') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-sm font-bold">+ Unggah Berkas</a>
</div>

<div class="glass-card overflow-x-auto">
    <table class="w-full text-sm min-w-[760px]">
        <thead>
            <tr class="text-left text-slate-400 border-b border-white/10">
                <th class="px-4 py-3">Judul</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Ukuran</th>
                <th class="px-4 py-3">Unduhan</th>
                <th class="px-4 py-3">Frontpage</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse ($files as $file)
                <tr>
                    <td class="px-4 py-3">
                        <span class="font-semibold text-white">{{ $file->title }}</span>
                        <span class="block text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($file->description, 60) }}</span>
                        <span class="block text-xs text-slate-500 font-mono">{{ $file->original_name }}</span>
                    </td>
                    <td class="px-4 py-3 text-slate-400">{{ $file->category ?? '—' }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $file->humanSize() }}</td>
                    <td class="px-4 py-3">{{ number_format($file->download_count, 0, ',', '.') }}×</td>
                    <td class="px-4 py-3">
                        @if ($file->show_on_frontpage)
                            <span class="text-xs px-2 py-1 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">Ya</span>
                        @else
                            <span class="text-xs px-2 py-1 rounded-full bg-slate-500/15 text-slate-300 border border-slate-500/30">Tidak</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-slate-400 whitespace-nowrap">{{ $file->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <button type="button" onclick="copyLink('{{ $file->downloadUrl() }}', this)" class="text-cyan-300 hover:underline mr-3">Salin tautan</button>
                        <a href="{{ $file->downloadUrl() }}" class="text-cyan-300 hover:underline mr-3">Unduh</a>
                        <a href="{{ route('admin.files.edit', $file) }}" class="text-cyan-300 hover:underline mr-3">Edit</a>
                        <form method="POST" action="{{ route('admin.files.destroy', $file) }}" class="inline" onsubmit="return confirm('Hapus {{ addslashes($file->title) }} beserta file-nya?')">
                            @csrf @method('DELETE')
                            <button class="text-red-300 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">Belum ada berkas. Unggah berkas pertama lewat tombol di atas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $files->links() }}</div>

<script>
function copyLink(url, btn) {
    const done = () => { const t = btn.textContent; btn.textContent = 'Tersalin ✓'; setTimeout(() => btn.textContent = t, 2000); };
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(done).catch(() => fallbackCopy(url, done));
    } else {
        fallbackCopy(url, done);
    }
}
function fallbackCopy(text, done) {
    const ta = document.createElement('textarea');
    ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
    document.body.appendChild(ta); ta.select();
    try { document.execCommand('copy'); done(); } catch (e) { prompt('Salin tautan ini:', text); }
    document.body.removeChild(ta);
}
</script>
@endsection
