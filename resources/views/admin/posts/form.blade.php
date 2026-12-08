@extends('layouts.admin', ['title' => $post->exists ? 'Edit Berita' : 'Berita Baru'])

@section('content')
<div class="grid lg:grid-cols-3 gap-6 items-start">
    <div class="lg:col-span-2 glass-card p-6 sm:p-8">
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-500/40 bg-red-500/10 text-red-200 px-4 py-3 text-sm">{{ implode(' ', $errors->all()) }}</div>
        @endif
        <form method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="space-y-5">
            @csrf
            @if ($post->exists) @method('PUT') @endif

            @if ($post->exists && $post->ai_generated)
                <div class="rounded-xl border border-violet-500/40 bg-violet-500/10 text-violet-200 px-4 py-3 text-sm">
                    Draf ini dibuat dengan bantuan AI (model: {{ $post->ai_model ?? '—' }}, topik: {{ $post->ai_topic ?? '—' }}).
                    <strong>Harap dibaca, diperiksa kebenarannya, dan diedit sebelum diterbitkan.</strong>
                </div>
            @endif

            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Judul</label>
                <input name="title" required maxlength="200" value="{{ old('title', $post->title) }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Ringkasan</label>
                <textarea name="excerpt" rows="2" maxlength="500" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Isi berita</label>
                <input id="post-body" type="hidden" name="body" value="{{ old('body', $post->body) }}">
                <trix-editor input="post-body" class="trix-content"></trix-editor>
                <p class="mt-2 text-xs text-slate-400"><span id="body-word-count">0</span> kata · Gambar bisa diseret ke dalam editor, ditempel (Ctrl+V), atau lewat tombol lampiran di toolbar.</p>
            </div>
            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1.5">Kategori</label>
                    <input name="category" maxlength="80" value="{{ old('category', $post->category) }}" placeholder="mis. Aplikasi" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1.5">Status</label>
                    <select name="status" class="w-full rounded-xl bg-cosmic-900 border border-white/10 px-4 py-3 text-white focus:outline-none">
                        <option value="draft" @selected(old('status', $post->status) === 'draft')>Draf</option>
                        <option value="published" @selected(old('status', $post->status) === 'published')>Terbit</option>
                        <option value="scheduled" @selected(old('status', $post->status) === 'scheduled')>Terjadwal</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1.5">Tanggal terbit</label>
                    <input name="published_at" type="datetime-local" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                </div>
            </div>
            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1.5">Penulis</label>
                    <input name="author" maxlength="100" value="{{ old('author', $post->author ?? 'Dwi Wahyudi') }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1.5">Hashtag</label>
                    <input name="hashtags" maxlength="255" value="{{ old('hashtags', $post->hashtags) }}" placeholder="#PakWi #SMAN2" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1.5">Gambar sampul (URL)</label>
                    <input id="cover-image-url" name="cover_image" maxlength="255" value="{{ old('cover_image', $post->cover_image) }}" placeholder="/uploads/posts/… atau https://…" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                    <div class="mt-2 flex flex-wrap items-center gap-3">
                        <label class="px-3 py-2 rounded-lg bg-white/10 text-xs font-semibold text-white hover:bg-white/20 cursor-pointer">Unggah gambar sampul
                            <input id="cover-image-file" type="file" accept="image/*" class="hidden">
                        </label>
                        <span id="cover-upload-status" class="text-xs text-slate-400"></span>
                    </div>
                    <img id="cover-preview" src="{{ old('cover_image', $post->cover_image) }}" alt="" class="mt-3 w-full max-w-xs rounded-xl {{ old('cover_image', $post->cover_image) ? '' : 'hidden' }}">
                </div>
            </div>
            <div class="flex flex-wrap gap-3 pt-2">
                <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold hover:opacity-90 transition">Simpan</button>
                @if ($post->exists && $post->status !== 'published')
                    <button type="submit" formaction="{{ route('admin.posts.publish', $post) }}" formmethod="POST" class="px-6 py-3 rounded-xl bg-emerald-600 text-white font-bold hover:bg-emerald-500 transition">Simpan &amp; Terbitkan</button>
                @endif
                <a href="{{ route('admin.posts.index') }}" class="px-6 py-3 rounded-xl glass font-semibold text-slate-200">Kembali</a>
            </div>
        </form>
    </div>

    {{-- Panel berbagi --}}
    <div class="space-y-6">
        @if ($post->exists)
            <div class="glass-card p-6">
                <h2 class="font-bold text-white mb-1">Bagikan ke Media Sosial</h2>
                <p class="text-xs text-amber-300 mb-4">⚠ Posting otomatis belum aktif — butuh kredensial (token API) tiap platform. Untuk sekarang: salin caption, bagikan manual lewat tautan, lalu tandai statusnya di sini.</p>
                <div class="space-y-4">
                    @foreach ($post->shares as $share)
                        <div class="rounded-xl bg-white/5 p-4" x-data="{ copied: false }">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-white capitalize">{{ $share->platform }}</span>
                                <span class="text-xs px-2 py-1 rounded-full {{ $share->status === 'dibagikan' ? 'bg-emerald-500/15 text-emerald-300' : ($share->status === 'siap' ? 'bg-blue-500/15 text-blue-300' : 'bg-slate-500/15 text-slate-300') }}">{{ $share->status }}</span>
                            </div>
                            <p class="mt-2 text-xs text-slate-400 whitespace-pre-wrap break-words">{{ $share->caption ?? $post->caption() }}</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <button type="button" @click="navigator.clipboard.writeText(@js($share->caption ?? $post->caption())); copied = true; setTimeout(() => copied = false, 2000)" class="px-3 py-1.5 rounded-lg bg-white/10 text-xs font-semibold text-white hover:bg-white/20">
                                    <span x-show="!copied">Salin caption</span><span x-show="copied" x-cloak>Disalin ✓</span>
                                </button>
                                @if ($post->status === 'published')
                                    <a href="{{ $post->shareUrl($share->platform) }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-cyan-500/20 text-xs font-semibold text-cyan-200 hover:bg-cyan-500/30">Buka tautan berbagi ↗</a>
                                @endif
                                @if ($share->shared_url)
                                    <a href="{{ $share->shared_url }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-white/10 text-xs font-semibold text-slate-200">Lihat postingan ↗</a>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('admin.posts.share', $post) }}" class="mt-3 flex flex-wrap gap-2">
                                @csrf
                                <input type="hidden" name="platform" value="{{ $share->platform }}">
                                <select name="status" class="rounded-lg bg-cosmic-900 border border-white/10 px-2 py-1.5 text-xs text-white">
                                    <option value="belum" @selected($share->status === 'belum')>Belum dibagikan</option>
                                    <option value="siap" @selected($share->status === 'siap')>Siap dibagikan</option>
                                    <option value="dibagikan" @selected($share->status === 'dibagikan')>Sudah dibagikan</option>
                                </select>
                                <input name="shared_url" type="url" placeholder="URL postingan (opsional)" value="{{ $share->shared_url }}" class="flex-1 min-w-40 rounded-lg bg-white/5 border border-white/10 px-2 py-1.5 text-xs text-white placeholder:text-slate-500">
                                <button class="px-3 py-1.5 rounded-lg bg-white/10 text-xs font-semibold text-white hover:bg-white/20">Simpan status</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="glass-card p-6">
                <h2 class="font-bold text-white mb-2">Bagikan ke Media Sosial</h2>
                <p class="text-sm text-slate-400">Panel berbagi (caption + status per platform) tersedia setelah berita disimpan.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('head')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.0.8/dist/trix.css">
<style>
    trix-toolbar { background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1); border-bottom: 0; border-radius: .75rem .75rem 0 0; padding: .25rem; }
    trix-toolbar .trix-button-group { border-color: rgba(255,255,255,.15); }
    trix-toolbar .trix-button { filter: invert(1); }
    trix-toolbar .trix-button.trix-active { background: rgba(255,255,255,.2); }
    trix-toolbar .trix-button:disabled { opacity: .35; }
    trix-editor { background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1); border-radius: 0 0 .75rem .75rem; color: #e2e8f0; min-height: 18rem; padding: 1rem 1.25rem; }
    trix-editor:focus { outline: none; border-color: #22d3ee; }
    trix-editor a { color: #22d3ee; }
    trix-editor img { max-width: 100%; border-radius: .5rem; }
    trix-editor .attachment__caption { color: #94a3b8; }
    trix-editor h1 { font-size: 1.5rem; font-weight: 800; color: #fff; }
    trix-editor blockquote { border-left: 3px solid #22d3ee; padding-left: 1rem; color: #cbd5e1; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/trix@2.0.8/dist/trix.umd.min.js"></script>
<script>
(function () {
    var uploadUrl = @js(route('admin.posts.upload-image'));
    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function uploadImage(file) {
        var form = new FormData();
        form.append('file', file);
        return fetch(uploadUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
            body: form
        }).then(function (r) {
            if (!r.ok) throw new Error('upload gagal');
            return r.json();
        }).then(function (data) { return data.url; });
    }

    // Unggah gambar yang diseret/ditempel/dilampirkan di editor
    document.addEventListener('trix-attachment-add', function (event) {
        var attachment = event.attachment;
        if (!attachment.file) return;
        uploadImage(attachment.file).then(function (url) {
            attachment.setAttributes({ url: url, href: url });
        }).catch(function () {
            attachment.remove();
            alert('Gagal mengunggah gambar. Coba lagi atau gunakan gambar yang lebih kecil (maks 4 MB, JPG/PNG/WebP/GIF).');
        });
    });

    // Hitung kata isi berita
    var editor = document.querySelector('trix-editor');
    var countEl = document.getElementById('body-word-count');
    function updateCount() {
        var text = editor.editor.getDocument().toString().trim();
        countEl.textContent = text ? text.split(/\s+/).length : 0;
    }
    editor.addEventListener('trix-change', updateCount);
    updateCount();

    // Unggah gambar sampul
    var coverFile = document.getElementById('cover-image-file');
    if (coverFile) {
        coverFile.addEventListener('change', function (e) {
            var file = e.target.files[0];
            if (!file) return;
            var status = document.getElementById('cover-upload-status');
            status.textContent = 'Mengunggah…';
            uploadImage(file).then(function (url) {
                document.getElementById('cover-image-url').value = url;
                var prev = document.getElementById('cover-preview');
                prev.src = url;
                prev.classList.remove('hidden');
                status.textContent = 'Terunggah.';
            }).catch(function () {
                status.textContent = 'Gagal mengunggah. Maks 4 MB, format JPG/PNG/WebP/GIF.';
            });
        });
    }
})();
</script>
@endpush
