@extends('layouts.admin', ['title' => $file->exists ? 'Edit Berkas' : 'Unggah Berkas'])

@section('content')
<div class="max-w-3xl glass-card p-6 sm:p-8">
    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-500/40 bg-red-500/10 text-red-200 px-4 py-3 text-sm">{{ implode(' ', $errors->all()) }}</div>
    @endif
    <form method="POST" action="{{ $file->exists ? route('admin.files.update', $file) : route('admin.files.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if ($file->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-semibold text-slate-200 mb-1.5">Judul</label>
            <input name="title" required maxlength="150" value="{{ old('title', $file->title) }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-200 mb-1.5">Deskripsi singkat <span class="text-slate-500 font-normal">(opsional)</span></label>
            <textarea name="description" rows="3" maxlength="1000" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">{{ old('description', $file->description) }}</textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Kategori <span class="text-slate-500 font-normal">(opsional)</span></label>
                <input name="category" maxlength="80" list="kategori-berkas" value="{{ old('category', $file->category) }}" placeholder="mis. Aplikasi" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                <datalist id="kategori-berkas">
                    @foreach (['Aplikasi', 'Dokumen', 'Media'] as $cat)
                        <option value="{{ $cat }}">
                    @endforeach
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}">
                    @endforeach
                </datalist>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Urutan</label>
                <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $file->sort_order ?? 0) }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-200 mb-1.5">Berkas {{ $file->exists ? '(kosongkan bila tidak diganti)' : '' }}</label>
            @if ($file->exists)
                <p class="text-sm text-slate-400 mb-2">Berkas saat ini: <span class="text-slate-200 font-mono">{{ $file->original_name }}</span> ({{ $file->humanSize() }}) — <a href="{{ $file->downloadUrl() }}" class="text-cyan-300 hover:underline">unduh</a></p>
            @endif
            <input type="file" name="file" {{ $file->exists ? '' : 'required' }} class="w-full text-sm text-slate-200 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-cyan-500/15 file:text-cyan-300 hover:file:bg-cyan-500/25">
            <p class="text-xs text-slate-500 mt-2">Maks 100 MB. Tipe: apk, zip, pdf, doc, docx, xls, xlsx, ppt, pptx, txt, gambar (jpg/png/gif/webp), mp4, mp3.</p>
        </div>
        <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3">
            <label class="flex items-start gap-2 text-sm text-slate-200">
                <input type="checkbox" name="show_on_frontpage" value="1" @checked(old('show_on_frontpage', $file->show_on_frontpage)) class="accent-cyan-500 mt-0.5">
                <span><span class="font-semibold">Tampilkan di frontpage</span><br><span class="text-slate-400 text-xs">Berkas tampil di halaman utama dan di halaman Berkas. Bila tidak dicentang, berkas tetap bisa diunduh lewat tautan langsungnya — hanya yang punya tautan yang bisa menemukan (unlisted).</span></span>
            </label>
        </div>
        <div class="flex gap-3 pt-2">
            <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold hover:opacity-90 transition">Simpan</button>
            <a href="{{ route('admin.files.index') }}" class="px-6 py-3 rounded-xl glass font-semibold text-slate-200">Batal</a>
        </div>
    </form>
</div>
@endsection
