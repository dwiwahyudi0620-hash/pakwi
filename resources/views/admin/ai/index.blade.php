@extends('layouts.admin', ['title' => 'Berita AI'])

@section('content')
<div class="grid lg:grid-cols-3 gap-6 items-start">
    <div class="lg:col-span-2 glass-card p-6 sm:p-8">
        <h2 class="text-lg font-bold text-white">Buat Draf Berita dengan AI</h2>
        <p class="mt-1 text-sm text-slate-400">AI hanya membuat <strong class="text-slate-200">draf</strong>. Draf tersimpan sebagai DRAF, wajib Anda baca dan edit, lalu terbitkan manual. AI tidak pernah menerbitkan sendiri.</p>

        @if (! $configured)
            <div class="mt-5 rounded-xl border border-amber-500/40 bg-amber-500/10 text-amber-200 px-4 py-3 text-sm">
                <strong>Fitur AI belum aktif.</strong> Kunci API Gemini belum diatur. Isi di <a href="{{ route('admin.settings.index') }}" class="underline font-semibold">Pengaturan → Pengaturan AI (Gemini)</a>.
                Tambahkan kunci API di pengaturan server, atau isi lewat pengaturan situs (bila disediakan). Fitur ini tidak akan berpura-pura menghasilkan dengan AI tanpa kunci.
            </div>
        @else
            <p class="mt-5 text-sm text-emerald-300">✓ Kunci API Gemini terpasang ({{ $keyHint }}), model {{ $model }}.</p>
        @endif

        <form method="POST" action="{{ route('admin.ai.generate') }}" class="mt-6 space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Topik / judul berita</label>
                <input name="topic" required maxlength="200" value="{{ old('topic') }}" placeholder="mis. Peluncuran Duel Python KKA X" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Poin-poin penting (fakta yang harus ada)</label>
                <textarea name="points" required rows="6" maxlength="3000" placeholder="Tulis fakta-fakta: tanggal, nama, angka, tautan. AI hanya menyusun dari poin ini — jangan biarkan AI mengarang angka." class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">{{ old('points') }}</textarea>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1.5">Gaya bahasa</label>
                    <select name="style" class="w-full rounded-xl bg-cosmic-900 border border-white/10 px-4 py-3 text-white focus:outline-none">
                        <option value="formal" @selected(old('style', setting('ai_style', 'formal')) === 'formal')>Formal</option>
                        <option value="santai" @selected(old('style', setting('ai_style', 'formal')) === 'santai')>Santai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1.5">Panjang</label>
                    <select name="length" class="w-full rounded-xl bg-cosmic-900 border border-white/10 px-4 py-3 text-white focus:outline-none">
                        <option value="singkat" @selected(old('length', setting('ai_length', 'sedang')) === 'singkat')>Singkat</option>
                        <option value="sedang" @selected(old('length', setting('ai_length', 'sedang')) === 'sedang')>Sedang</option>
                        <option value="panjang" @selected(old('length', setting('ai_length', 'sedang')) === 'panjang')>Panjang</option>
                    </select>
                </div>
            </div>
            <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white font-bold hover:opacity-90 transition disabled:opacity-50" {{ $configured ? '' : 'disabled' }}>Buat Draf dengan AI</button>
        </form>
    </div>

    <div class="glass-card p-6">
        <h2 class="font-bold text-white mb-4">Riwayat Pembuatan AI</h2>
        <ul class="space-y-3 text-sm">
            @forelse ($generations as $gen)
                <li class="rounded-xl bg-white/5 p-3">
                    <p class="font-semibold text-white">{{ $gen->topic }}</p>
                    <p class="text-xs text-slate-500">{{ $gen->created_at->format('d M Y H:i') }} · {{ $gen->model }} · {{ $gen->status }}</p>
                    @if ($gen->post)
                        <a href="{{ route('admin.posts.edit', $gen->post) }}" class="text-xs text-cyan-300 hover:underline">Buka draf →</a>
                    @endif
                </li>
            @empty
                <li class="text-slate-500">Belum ada riwayat.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
