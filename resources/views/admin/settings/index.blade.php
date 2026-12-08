@extends('layouts.admin', ['title' => 'Pengaturan Situs'])

@section('content')
@php
    $s = fn($k) => old($k, $settings[$k] ?? '');
    $field = function ($key, $label, $placeholder = '', $type = 'text') use ($s) {
        return '<div><label class="block text-sm font-semibold text-slate-200 mb-1.5">' . e($label) . '</label>'
            . '<input type="' . e($type) . '" name="' . e($key) . '" value="' . e($s($key)) . '" placeholder="' . e($placeholder) . '" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400"></div>';
    };
@endphp

<div class="space-y-6 max-w-4xl">
    {{-- Situs --}}
    <form method="POST" action="{{ route('admin.settings.update') }}" class="glass-card p-6 sm:p-8 space-y-5">
        @csrf
        <input type="hidden" name="group" value="site">
        <h2 class="text-lg font-bold text-white">Identitas Situs</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            {!! $field('site_name', 'Nama situs', 'Pak Wi') !!}
            {!! $field('site_title', 'Nama lengkap pemilik', 'Dwi Wahyudi, S.Kom., M.Pd.') !!}
        </div>
        {!! $field('tagline', 'Tagline', 'Guru yang mengajar, engineer yang membangun.') !!}
        {!! $field('hero_title', 'Judul hero (Beranda)', 'Dwi Wahyudi') !!}
        {!! $field('hero_subtitle', 'Subjudul hero', 'Pak Wi') !!}
        <div>
            <label class="block text-sm font-semibold text-slate-200 mb-1.5">Teks hero</label>
            <textarea name="hero_text" rows="3" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">{{ $s('hero_text') }}</textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            {!! $field('profile_photo_url', 'URL foto profil', '/images/foto-profil.jpg atau https://…/foto.jpg') !!}
            {!! $field('cv_url', 'URL CV', 'http://…/about', 'url') !!}
        </div>
        {!! $field('location', 'Lokasi', 'SMAN 2 Kota Mojokerto, Jawa Timur') !!}
        <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold">Simpan Identitas</button>
    </form>

    {{-- Statistik --}}
    <form method="POST" action="{{ route('admin.settings.update') }}" class="glass-card p-6 sm:p-8 space-y-5">
        @csrf
        <input type="hidden" name="group" value="stats">
        <h2 class="text-lg font-bold text-white">Statistik Beranda</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            {!! $field('stat_teaching_years', 'Tahun mengajar (angka)', '18') !!}
            {!! $field('stat_teaching_label', 'Label tahun mengajar', 'Tahun Mengajar') !!}
            {!! $field('stat_apps', 'Jumlah aplikasi (angka)', '12') !!}
            {!! $field('stat_apps_label', 'Label aplikasi', 'Aplikasi Dibangun') !!}
            {!! $field('stat_students', 'Jumlah siswa (angka)', '1.273') !!}
            {!! $field('stat_students_label', 'Label siswa', 'Siswa Gladi ASAS 2026') !!}
            {!! $field('stat_roles', 'Jumlah komunitas (angka)', '3') !!}
            {!! $field('stat_roles_label', 'Label komunitas', 'Komunitas Dipimpin') !!}
        </div>
        <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold">Simpan Statistik</button>
    </form>

    {{-- Kontak --}}
    <form method="POST" action="{{ route('admin.settings.update') }}" class="glass-card p-6 sm:p-8 space-y-5">
        @csrf
        <input type="hidden" name="group" value="contact">
        <h2 class="text-lg font-bold text-white">Kontak Publik</h2>
        <p class="text-sm text-slate-400">Kosongkan bila belum ingin ditampilkan. Email/WhatsApp yang diisi akan tampil di halaman Kontak dan footer.</p>
        <div class="grid sm:grid-cols-2 gap-4">
            {!! $field('email', 'Email publik', 'nama@contoh.id', 'email') !!}
            {!! $field('whatsapp', 'Tautan WhatsApp', 'https://wa.me/62…', 'url') !!}
        </div>
        <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold">Simpan Kontak</button>
    </form>

    {{-- Sosial --}}
    <form method="POST" action="{{ route('admin.settings.update') }}" class="glass-card p-6 sm:p-8 space-y-5">
        @csrf
        <input type="hidden" name="group" value="social">
        <h2 class="text-lg font-bold text-white">Tautan Media Sosial</h2>
        <p class="text-sm text-slate-400">Isi URL lengkap profil. Yang kosong tidak ditampilkan di situs.</p>
        <div class="grid sm:grid-cols-2 gap-4">
            {!! $field('instagram', 'Instagram', 'https://instagram.com/…', 'url') !!}
            {!! $field('facebook', 'Facebook', 'https://facebook.com/…', 'url') !!}
            {!! $field('youtube', 'YouTube', 'https://youtube.com/@…', 'url') !!}
            {!! $field('tiktok', 'TikTok', 'https://tiktok.com/@…', 'url') !!}
            {!! $field('x', 'X (Twitter)', 'https://x.com/…', 'url') !!}
            {!! $field('linkedin', 'LinkedIn', 'https://linkedin.com/in/…', 'url') !!}
            {!! $field('github', 'GitHub', 'https://github.com/…', 'url') !!}
        </div>
        <div class="rounded-xl border border-amber-500/40 bg-amber-500/10 px-4 py-3 text-sm text-amber-200">
            <strong>Posting otomatis belum aktif.</strong> Saklar di bawah hanya menyimpan preferensi — posting otomatis ke Instagram/Facebook/WhatsApp/X butuh kredensial (token API) masing-masing platform, yang belum ada. Sampai ada kredensial, gunakan tombol salin caption di halaman Berita.
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
            @foreach (['auto_post_instagram' => 'Auto-post Instagram', 'auto_post_facebook' => 'Auto-post Facebook', 'auto_post_whatsapp' => 'Auto-post WhatsApp', 'auto_post_x' => 'Auto-post X'] as $key => $label)
                <label class="flex items-center gap-2 text-slate-200"><input type="checkbox" name="{{ $key }}" value="1" @checked($settings[$key] ?? false) class="accent-cyan-500"> {{ $label }}</label>
            @endforeach
        </div>
        <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold">Simpan Media Sosial</button>
    </form>

    {{-- AI --}}
    <form method="POST" action="{{ route('admin.settings.update') }}" class="glass-card p-6 sm:p-8 space-y-5">
        @csrf
        <input type="hidden" name="group" value="ai">
        <h2 class="text-lg font-bold text-white">Pengaturan AI (Gemini)</h2>
        @if ($aiConfigured)
            <p class="text-sm text-emerald-300">✓ Kunci API Gemini terpasang ({{ $aiKeyHint }}). Kunci disimpan di env server, bukan di database.</p>
        @else
            <p class="text-sm text-amber-300">Kunci API Gemini belum diatur. Tambahkan <code class="font-mono">GEMINI_API_KEY</code> ke file .env server, lalu restart layanan.</p>
        @endif
        <div class="grid sm:grid-cols-3 gap-4">
            {!! $field('ai_provider', 'Provider', 'gemini') !!}
            {!! $field('ai_model', 'Model', 'gemini-2.5-flash') !!}
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Gaya default</label>
                <select name="ai_style" class="w-full rounded-xl bg-cosmic-900 border border-white/10 px-4 py-3 text-white focus:outline-none">
                    <option value="formal" @selected($s('ai_style') === 'formal')>Formal</option>
                    <option value="santai" @selected($s('ai_style') === 'santai')>Santai</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-200 mb-1.5">Panjang default</label>
            <select name="ai_length" class="w-full sm:w-64 rounded-xl bg-cosmic-900 border border-white/10 px-4 py-3 text-white focus:outline-none">
                <option value="singkat" @selected($s('ai_length') === 'singkat')>Singkat</option>
                <option value="sedang" @selected($s('ai_length') === 'sedang')>Sedang</option>
                <option value="panjang" @selected($s('ai_length') === 'panjang')>Panjang</option>
            </select>
        </div>
        <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold">Simpan Pengaturan AI</button>
    </form>

    {{-- SEO --}}
    <form method="POST" action="{{ route('admin.settings.update') }}" class="glass-card p-6 sm:p-8 space-y-5">
        @csrf
        <input type="hidden" name="group" value="seo">
        <h2 class="text-lg font-bold text-white">SEO</h2>
        <div>
            <label class="block text-sm font-semibold text-slate-200 mb-1.5">Deskripsi situs (meta description)</label>
            <textarea name="seo_description" rows="2" maxlength="300" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">{{ $s('seo_description') }}</textarea>
        </div>
        <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold">Simpan SEO</button>
    </form>

    {{-- Kata sandi --}}
    <form method="POST" action="{{ route('admin.settings.password') }}" class="glass-card p-6 sm:p-8 space-y-5">
        @csrf
        <h2 class="text-lg font-bold text-white">Ganti Kata Sandi Admin</h2>
        @if ($errors->any())
            <div class="rounded-xl border border-red-500/40 bg-red-500/10 text-red-200 px-4 py-3 text-sm">{{ implode(' ', $errors->all()) }}</div>
        @endif
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Kata sandi saat ini</label>
                <input type="password" name="current_password" required class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Kata sandi baru (min. 8 karakter)</label>
                <input type="password" name="password" required minlength="8" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-1.5">Ulangi kata sandi baru</label>
                <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
            </div>
        </div>
        <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold">Ganti Kata Sandi</button>
    </form>
</div>
@endsection
