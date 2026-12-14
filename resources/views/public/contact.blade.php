@extends('layouts.public')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Kontak</p>
    <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Hubungi Pak Wi</h1>
    <p class="mt-2 text-slate-400 max-w-2xl">Untuk kolaborasi, undangan, atau pertanyaan seputar aplikasi pendidikan dan non-pendidikan — silakan kirim pesan.</p>

    <div class="mt-10 grid lg:grid-cols-5 gap-8">
        <div class="lg:col-span-3 glass-card p-6 sm:p-8">
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-500/40 bg-red-500/10 text-red-200 px-4 py-3 text-sm">
                    Mohon periksa isian: {{ implode(' ', $errors->all()) }}
                </div>
            @endif
            <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                @csrf
                <div class="hidden">
                    <label>Website <input type="text" name="website" value=""></label>
                </div>
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-200 mb-1.5">Nama</label>
                    <input id="name" name="name" required maxlength="100" value="{{ old('name') }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label for="contact" class="block text-sm font-semibold text-slate-200 mb-1.5">Email / nomor WA</label>
                    <input id="contact" name="contact" required maxlength="100" value="{{ old('contact') }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label for="subject" class="block text-sm font-semibold text-slate-200 mb-1.5">Perihal <span class="text-slate-500 font-normal">(opsional)</span></label>
                    <input id="subject" name="subject" maxlength="150" value="{{ old('subject') }}" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label for="message" class="block text-sm font-semibold text-slate-200 mb-1.5">Pesan</label>
                    <textarea id="message" name="message" required rows="6" maxlength="2000" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold shadow-glow hover:opacity-90 transition">Kirim Pesan</button>
            </form>
        </div>
        <div class="lg:col-span-2 space-y-5">
            <div class="glass-card p-6">
                <h2 class="font-bold text-white mb-3">Kontak Langsung</h2>
                <ul class="space-y-2 text-sm text-slate-300">
                    <li>{{ setting('location', 'Kota Mojokerto, Jawa Timur') }}</li>
                    @if (setting('email'))
                        <li><a class="text-cyan-300 hover:text-cyan-200" href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></li>
                    @else
                        <li class="text-slate-500">Email publik belum diisi pemilik.</li>
                    @endif
                    @if (setting('whatsapp'))
                        <li><a class="text-cyan-300 hover:text-cyan-200" href="{{ setting('whatsapp') }}" target="_blank" rel="noopener">WhatsApp →</a></li>
                    @endif
                </ul>
            </div>
            <div class="glass-card p-6">
                <h2 class="font-bold text-white mb-3">Tautan</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach (social_links() as $key => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-full glass text-xs font-semibold text-slate-200 hover:text-cyan-300 transition">{{ ucfirst($key) }}</a>
                    @endforeach
                    @if (setting('cv_url'))
                        <a href="{{ setting('cv_url') }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-full glass text-xs font-semibold text-slate-200 hover:text-cyan-300 transition">CV</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
