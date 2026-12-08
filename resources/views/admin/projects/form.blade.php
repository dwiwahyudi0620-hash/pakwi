@extends('layouts.admin', ['title' => $project->exists ? 'Edit Proyek / Aplikasi' : 'Tambah Proyek / Aplikasi'])

@section('content')
<div class="max-w-3xl glass-card p-6 sm:p-8">
    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-500/40 bg-red-500/10 text-red-200 px-4 py-3 text-sm">{{ implode(' ', $errors->all()) }}</div>
    @endif
    <form method="POST" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="space-y-5">
        @csrf
        @if ($project->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-semibold text-slate-200 mb-1.5">Judul</label>
            <input name="title" required maxlength="150" value="{{ old('title', $project->title) }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
        </div>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Jenis</label>
                <select name="kind" class="w-full rounded-xl bg-cosmic-900 border border-white/10 px-4 py-3 text-white focus:outline-none">
                    <option value="app" @selected(old('kind', $project->kind) === 'app')>Aplikasi</option>
                    <option value="portfolio" @selected(old('kind', $project->kind) === 'portfolio')>Portofolio</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Kategori</label>
                <input name="category" maxlength="80" value="{{ old('category', $project->category) }}" placeholder="mis. Latihan Soal" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Status</label>
                <select name="status" class="w-full rounded-xl bg-cosmic-900 border border-white/10 px-4 py-3 text-white focus:outline-none">
                    <option value="online" @selected(old('status', $project->status) === 'online')>Online</option>
                    <option value="beta" @selected(old('status', $project->status) === 'beta')>Beta</option>
                    <option value="internal" @selected(old('status', $project->status) === 'internal')>Internal</option>
                    <option value="development" @selected(old('status', $project->status) === 'development')>Pengembangan</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-200 mb-1.5">Deskripsi singkat</label>
            <textarea name="description" required rows="3" maxlength="1000" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">{{ old('description', $project->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-200 mb-1.5">Isi / detail <span class="text-slate-500 font-normal">(opsional, tampil di halaman detail portofolio)</span></label>
            <textarea name="body" rows="6" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">{{ old('body', $project->body) }}</textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">URL aplikasi / proyek</label>
                <input name="url" type="url" maxlength="255" value="{{ old('url', $project->url) }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">URL repositori <span class="text-slate-500 font-normal">(opsional)</span></label>
                <input name="repo_url" type="url" maxlength="255" value="{{ old('repo_url', $project->repo_url) }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
        </div>
        <div class="grid sm:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Tahun</label>
                <input name="year" maxlength="20" value="{{ old('year', $project->year) }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Peran</label>
                <input name="role" maxlength="100" value="{{ old('role', $project->role) }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Teknologi</label>
                <input name="tech" maxlength="200" value="{{ old('tech', $project->tech) }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Urutan</label>
                <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $project->sort_order ?? 0) }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Platform</label>
                <input name="platform" maxlength="100" value="{{ old('platform', $project->platform) }}" placeholder="mis. Web · Android" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Dampak</label>
                <input name="impact" maxlength="255" value="{{ old('impact', $project->impact) }}" placeholder="mis. Dipakai 419 siswa" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-200 mb-1.5">Ikon</label>
            <select name="icon" class="w-full sm:w-64 rounded-xl bg-cosmic-900 border border-white/10 px-4 py-3 text-white focus:outline-none">
                @foreach (['code' => 'Kode', 'game' => 'Game', 'book' => 'Belajar', 'trophy' => 'Lomba', 'note' => 'Catatan', 'spark' => 'AI', 'monitor' => 'Monitoring', 'chart' => 'Data', 'shield' => 'Keamanan', 'users' => 'Komunitas', 'exam' => 'Ujian'] as $key => $label)
                    <option value="{{ $key }}" @selected(old('icon', $project->icon ?? 'code') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex flex-wrap gap-4">
            <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="featured" value="1" @checked(old('featured', $project->featured)) class="accent-cyan-500"> Tampilkan sebagai unggulan di Beranda</label>
            <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="is_public" value="1" @checked(old('is_public', $project->is_public ?? true)) class="accent-cyan-500"> Tampil di situs publik</label>
        </div>
        <div class="flex gap-3 pt-2">
            <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold hover:opacity-90 transition">Simpan</button>
            <a href="{{ route('admin.projects.index') }}" class="px-6 py-3 rounded-xl glass font-semibold text-slate-200">Batal</a>
        </div>
    </form>
</div>
@endsection
