@extends('layouts.admin', ['title' => 'Pengguna'])

@section('content')
<div class="glass-card overflow-x-auto">
    <table class="w-full text-sm min-w-[560px]">
        <thead>
            <tr class="text-left text-slate-400 border-b border-white/10">
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Peran</th>
                <th class="px-4 py-3">Terdaftar</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse ($users as $user)
                <tr>
                    <td class="px-4 py-3 font-semibold text-white">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-slate-400">{{ $user->email }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-1 rounded-full {{ $user->is_admin ? 'bg-amber-500/15 text-amber-300' : 'bg-slate-500/15 text-slate-300' }}">{{ $user->is_admin ? 'Admin' : 'Pengguna' }}</span>
                    </td>
                    <td class="px-4 py-3 text-slate-400">{{ $user->created_at->format('d M Y H:i') }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        @if ($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle-admin', $user) }}" class="inline">
                                @csrf
                                <button class="text-cyan-300 hover:underline mr-3">{{ $user->is_admin ? 'Cabut admin' : 'Jadikan admin' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Hapus pengguna {{ $user->email }}?')">
                                @csrf @method('DELETE')
                                <button class="text-red-300 hover:underline">Hapus</button>
                            </form>
                        @else
                            <span class="text-slate-500">Akun ini</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada pengguna terdaftar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $users->links() }}</div>
<p class="mt-4 text-xs text-slate-500">Pendaftaran publik saat ini mati, jadi daftar ini hanya berisi akun yang dibuat langsung. Kata sandi tidak pernah ditampilkan di sini.</p>
@endsection
