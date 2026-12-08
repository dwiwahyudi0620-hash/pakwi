@extends('layouts.admin', ['title' => 'Kelola Tentang'])

@section('content')
<div class="grid lg:grid-cols-2 gap-6 items-start">
    {{-- Bio --}}
    <div class="glass-card p-6 sm:p-8">
        <h2 class="text-lg font-bold text-white mb-4">Bio &amp; Peran</h2>
        <form method="POST" action="{{ route('admin.about.bio') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Bio</label>
                <textarea name="about_bio" rows="8" required maxlength="5000" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">{{ old('about_bio', setting('about_bio')) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Peran &amp; jabatan <span class="text-slate-500 font-normal">(pisahkan dengan |)</span></label>
                <textarea name="about_roles" rows="3" maxlength="1000" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">{{ old('about_roles', setting('about_roles')) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">URL foto profil</label>
                <input name="profile_photo_url" type="text" maxlength="255" value="{{ old('profile_photo_url', setting('profile_photo_url')) }}" placeholder="/images/foto-profil.jpg atau https://…/foto.jpg" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
            <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold hover:opacity-90 transition">Simpan Bio</button>
        </form>
    </div>

    <div class="space-y-6">
        {{-- Linimasa --}}
        <div class="glass-card p-6">
            <h2 class="text-lg font-bold text-white mb-4">Linimasa</h2>
            <ul class="space-y-2 text-sm mb-5">
                @foreach ($timeline as $item)
                    <li class="flex items-center justify-between gap-3 rounded-lg bg-white/5 px-3 py-2">
                        <span><span class="font-mono text-cyan-300">{{ $item->year }}</span> · <span class="text-white">{{ $item->title }}</span></span>
                        <form method="POST" action="{{ route('admin.about.timeline.destroy', $item) }}" onsubmit="return confirm('Hapus item linimasa ini?')">@csrf @method('DELETE')<button class="text-red-300 text-xs">Hapus</button></form>
                    </li>
                @endforeach
            </ul>
            <form method="POST" action="{{ route('admin.about.timeline.store') }}" class="flex flex-wrap gap-2">
                @csrf
                <input name="year" required maxlength="20" placeholder="Tahun" class="w-24 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <input name="title" required maxlength="200" placeholder="Judul" class="flex-1 min-w-40 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <input name="description" maxlength="500" placeholder="Keterangan (opsional)" class="flex-1 min-w-40 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <button class="px-4 py-2 rounded-lg bg-white/10 text-sm font-semibold text-white">+ Tambah</button>
            </form>
        </div>

        {{-- Keahlian --}}
        <div class="glass-card p-6">
            <h2 class="text-lg font-bold text-white mb-4">Keahlian</h2>
            <div class="flex flex-wrap gap-2 mb-5">
                @foreach ($skills as $skill)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-cyan-500/10 border border-cyan-500/30 text-cyan-200 text-xs font-semibold">
                        {{ $skill->name }}
                        <form method="POST" action="{{ route('admin.about.skill.destroy', $skill) }}" class="inline" onsubmit="return confirm('Hapus keahlian ini?')">@csrf @method('DELETE')<button class="text-red-300">✕</button></form>
                    </span>
                @endforeach
            </div>
            <form method="POST" action="{{ route('admin.about.skill.store') }}" class="flex gap-2">
                @csrf
                <input name="name" required maxlength="150" placeholder="Keahlian baru" class="flex-1 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <input name="category" maxlength="80" placeholder="Kategori" class="w-32 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <button class="px-4 py-2 rounded-lg bg-white/10 text-sm font-semibold text-white">+ Tambah</button>
            </form>
        </div>

        {{-- Sertifikasi --}}
        <div class="glass-card p-6">
            <h2 class="text-lg font-bold text-white mb-4">Sertifikasi</h2>
            <ul class="space-y-2 text-sm mb-5">
                @foreach ($certifications as $cert)
                    <li class="flex items-center justify-between gap-3 rounded-lg bg-white/5 px-3 py-2">
                        <span><span class="text-white">{{ $cert->name }}</span> <span class="text-slate-500">— {{ $cert->issuer }} {{ $cert->year }}</span></span>
                        <form method="POST" action="{{ route('admin.about.certification.destroy', $cert) }}" onsubmit="return confirm('Hapus sertifikasi ini?')">@csrf @method('DELETE')<button class="text-red-300 text-xs">Hapus</button></form>
                    </li>
                @endforeach
            </ul>
            <form method="POST" action="{{ route('admin.about.certification.store') }}" class="flex flex-wrap gap-2">
                @csrf
                <input name="name" required maxlength="200" placeholder="Nama sertifikasi" class="flex-1 min-w-40 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <input name="issuer" maxlength="150" placeholder="Penerbit" class="w-36 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <input name="year" maxlength="20" placeholder="Tahun" class="w-20 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <button class="px-4 py-2 rounded-lg bg-white/10 text-sm font-semibold text-white">+ Tambah</button>
            </form>
        </div>
    </div>
</div>
@endsection
