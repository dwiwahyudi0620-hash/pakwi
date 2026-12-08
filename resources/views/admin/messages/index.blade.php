@extends('layouts.admin', ['title' => 'Pesan Masuk'])

@section('content')
<div class="glass-card overflow-x-auto">
    <table class="w-full text-sm min-w-[560px]">
        <thead>
            <tr class="text-left text-slate-400 border-b border-white/10">
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Kontak</th>
                <th class="px-4 py-3">Perihal</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse ($messages as $msg)
                <tr>
                    <td class="px-4 py-3 font-semibold text-white">{{ $msg->name }}</td>
                    <td class="px-4 py-3 text-slate-400">{{ $msg->contact }}</td>
                    <td class="px-4 py-3 text-slate-400">{{ $msg->subject ?? '—' }}</td>
                    <td class="px-4 py-3 text-slate-400">{{ $msg->created_at->format('d M Y H:i') }}</td>
                    <td class="px-4 py-3"><span class="text-xs px-2 py-1 rounded-full {{ $msg->is_read ? 'bg-slate-500/15 text-slate-300' : 'bg-cyan-500/15 text-cyan-300' }}">{{ $msg->is_read ? 'Dibaca' : 'Baru' }}</span></td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('admin.messages.show', $msg) }}" class="text-cyan-300 hover:underline mr-3">Baca</a>
                        <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" class="inline" onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-300 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada pesan masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $messages->links() }}</div>
@endsection
