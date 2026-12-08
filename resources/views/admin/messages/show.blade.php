@extends('layouts.admin', ['title' => 'Pesan dari ' . $message->name])

@section('content')
<div class="max-w-2xl glass-card p-6 sm:p-8">
    <dl class="space-y-3 text-sm">
        <div class="flex gap-3"><dt class="w-24 shrink-0 text-slate-400">Nama</dt><dd class="font-semibold text-white">{{ $message->name }}</dd></div>
        <div class="flex gap-3"><dt class="w-24 shrink-0 text-slate-400">Kontak</dt><dd class="text-white">{{ $message->contact }}</dd></div>
        <div class="flex gap-3"><dt class="w-24 shrink-0 text-slate-400">Perihal</dt><dd class="text-white">{{ $message->subject ?? '—' }}</dd></div>
        <div class="flex gap-3"><dt class="w-24 shrink-0 text-slate-400">Tanggal</dt><dd class="text-white">{{ $message->created_at->format('d F Y, H:i') }}</dd></div>
    </dl>
    <div class="mt-6 pt-6 border-t border-white/10">
        <p class="text-sm font-semibold text-slate-200 mb-2">Pesan</p>
        <p class="text-slate-300 leading-relaxed whitespace-pre-wrap">{{ $message->message }}</p>
    </div>
    <div class="mt-8 flex gap-3">
        <a href="{{ route('admin.messages.index') }}" class="px-5 py-2.5 rounded-xl glass font-semibold text-slate-200">Kembali</a>
        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Hapus pesan ini?')">
            @csrf @method('DELETE')
            <button class="px-5 py-2.5 rounded-xl bg-red-600/20 text-red-300 font-semibold hover:bg-red-600/30">Hapus</button>
        </form>
    </div>
</div>
@endsection
