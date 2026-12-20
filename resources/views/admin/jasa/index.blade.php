@extends('layouts.admin', ['title' => 'Jasa Portofolio'])

@section('content')
@php $rupiah = fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.'); @endphp

<p class="text-sm text-slate-400 mb-6">
    Dashboard pesanan <span class="font-bold text-cyan-300">Jasa Dibuatkan</span> dari halaman
    <a href="{{ route('layanan.portofolio') }}" target="_blank" class="text-cyan-300 hover:underline">/portofolio-guru-dosen</a>.
    Pesanan dari formulir pemesanan/konsultasi masuk ke tabel di bawah ini.
</p>

{{-- Statistik ringkas --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="glass-card p-5">
        <p class="text-xs uppercase tracking-widest text-slate-400">Total Pesanan</p>
        <p class="mt-1 text-3xl font-extrabold text-white">{{ $totalCount }}</p>
        <p class="text-xs text-slate-500">di luar arsip ({{ $archivedCount }} diarsipkan)</p>
    </div>
    <div class="glass-card p-5">
        <p class="text-xs uppercase tracking-widest text-slate-400">Pesanan Baru</p>
        <p class="mt-1 text-3xl font-extrabold text-cyan-300">{{ $counts['baru'] ?? 0 }}</p>
        <p class="text-xs text-slate-500">belum dihubungi</p>
    </div>
    <div class="glass-card p-5">
        <p class="text-xs uppercase tracking-widest text-slate-400">Nilai Pesanan Aktif</p>
        <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">{{ $rupiah($activeValue) }}</p>
        <p class="text-xs text-slate-500">status berjalan, belum selesai/batal</p>
    </div>
    <div class="glass-card p-5">
        <p class="text-xs uppercase tracking-widest text-slate-400">Nilai Pesanan Selesai</p>
        <p class="mt-1 text-2xl sm:text-3xl font-extrabold text-emerald-300">{{ $rupiah($doneValue) }}</p>
        <p class="text-xs text-slate-500">{{ $counts['selesai'] ?? 0 }} pesanan selesai</p>
    </div>
</div>

{{-- Filter status --}}
<div class="flex flex-wrap gap-2 mb-4 text-sm">
    <a href="{{ route('admin.jasa.index') }}"
       class="px-3 py-1.5 rounded-full font-semibold {{ $activeStatus === null ? 'bg-cyan-500 text-slate-950' : 'glass text-slate-300 hover:bg-white/10' }}">
        Semua ({{ $totalCount }})
    </a>
    @foreach ($statuses as $key => $label)
        <a href="{{ route('admin.jasa.index', ['status' => $key]) }}"
           class="px-3 py-1.5 rounded-full font-semibold {{ $activeStatus === $key ? 'bg-cyan-500 text-slate-950' : 'glass text-slate-300 hover:bg-white/10' }}">
            {{ $label }} ({{ $counts[$key] ?? 0 }})
        </a>
    @endforeach
    <a href="{{ route('admin.jasa.index', ['status' => 'arsip']) }}"
       class="px-3 py-1.5 rounded-full font-semibold {{ $activeStatus === 'arsip' ? 'bg-cyan-500 text-slate-950' : 'glass text-slate-300 hover:bg-white/10' }}">
        Arsip ({{ $archivedCount }})
    </a>
</div>

{{-- Tabel pesanan --}}
<div class="glass-card overflow-x-auto mb-8">
    <table class="w-full text-sm min-w-[880px]">
        <thead>
            <tr class="text-left text-slate-400 border-b border-white/10">
                <th class="px-4 py-3">Pemesan</th>
                <th class="px-4 py-3">Paket &amp; Tambahan</th>
                <th class="px-4 py-3">Pesan / Kebutuhan</th>
                <th class="px-4 py-3">Nilai</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Status &amp; Catatan Admin</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5 align-top">
            @forelse ($orders as $order)
                <tr>
                    <td class="px-4 py-3">
                        <p class="font-semibold text-white">{{ $order->name }}</p>
                        <p class="text-slate-400 break-all">{{ $order->contact }}</p>
                    </td>
                    <td class="px-4 py-3 text-slate-300">
                        <p class="font-semibold text-white">{{ $order->package_name }}</p>
                        @if ($order->addons)
                            <ul class="mt-1 space-y-0.5 text-xs text-slate-400">
                                @foreach ($order->addons as $addon)
                                    <li>+ {{ $addon['name'] }} ({{ $rupiah($addon['price']) }})</li>
                                @endforeach
                            </ul>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-slate-400 max-w-[220px]">
                        <p class="whitespace-pre-line break-words">{{ $order->message ?: '—' }}</p>
                    </td>
                    <td class="px-4 py-3 font-bold text-white whitespace-nowrap">{{ $rupiah($order->total_price) }}</td>
                    <td class="px-4 py-3 text-slate-400 whitespace-nowrap">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('admin.jasa.update', $order) }}" class="space-y-2">
                            @csrf @method('PATCH')
                            <select name="status" class="w-full rounded-lg bg-white/5 border border-white/10 px-2.5 py-2 text-white focus:outline-none focus:border-cyan-400">
                                @foreach ($statuses as $key => $label)
                                    <option value="{{ $key }}" @selected($order->status === $key) class="bg-slate-900">{{ $label }}</option>
                                @endforeach
                            </select>
                            <input name="admin_note" value="{{ $order->admin_note }}" maxlength="2000" placeholder="Catatan admin…"
                                   class="w-full rounded-lg bg-white/5 border border-white/10 px-2.5 py-2 text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400">
                            <button class="px-3 py-1.5 rounded-lg bg-cyan-500/15 text-cyan-300 font-semibold hover:bg-cyan-500/25">Simpan</button>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-y-2">
                        <form method="POST" action="{{ route('admin.jasa.archive', $order) }}">
                            @csrf
                            <button class="text-amber-300 hover:underline">{{ $order->archived_at ? 'Pulihkan' : 'Arsipkan' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.jasa.destroy', $order) }}" onsubmit="return confirm('Hapus pesanan ini secara permanen?')">
                            @csrf @method('DELETE')
                            <button class="text-red-300 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">
                    {{ $activeStatus === 'arsip' ? 'Belum ada pesanan yang diarsipkan.' : 'Belum ada pesanan jasa pada filter ini.' }}
                </td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mb-10">{{ $orders->links() }}</div>

{{-- Harga paket & tambahan --}}
<div class="glass-card p-6">
    <h2 class="text-lg font-extrabold text-white">Harga Paket &amp; Tambahan</h2>
    <p class="mt-1 text-sm text-slate-400">
        Harga yang disimpan di sini langsung tampil di halaman jasa
        <a href="{{ route('layanan.portofolio') }}" target="_blank" class="text-cyan-300 hover:underline">/portofolio-guru-dosen</a>
        dan dipakai untuk nilai pesanan baru. Pesanan lama tidak berubah nilainya.
        Isi dalam rupiah tanpa titik, misalnya 499000.
    </p>
    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-red-500/40 bg-red-500/10 text-red-200 px-4 py-3 text-sm">
            Mohon periksa isian: {{ implode(' ', $errors->all()) }}
        </div>
    @endif
    <form method="POST" action="{{ route('admin.jasa.prices') }}" class="mt-5">
        @csrf
        <div class="grid sm:grid-cols-3 gap-4">
            @foreach ($packages as $package)
                <div>
                    <label for="price-{{ $package['slug'] }}" class="block text-sm font-semibold text-slate-200 mb-1.5">
                        Paket {{ $package['name'] }} <span class="text-slate-500 font-normal">(sekarang {{ $rupiah($package['price']) }})</span>
                    </label>
                    <input id="price-{{ $package['slug'] }}" name="package_prices[{{ $package['slug'] }}]" type="number" min="0" max="100000000" step="1000" required
                           value="{{ old('package_prices.' . $package['slug'], $package['price']) }}"
                           class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                </div>
            @endforeach
        </div>
        <div class="grid sm:grid-cols-3 gap-4 mt-4">
            @foreach ($addons as $addon)
                <div>
                    <label for="addon-{{ $addon['slug'] }}" class="block text-sm font-semibold text-slate-200 mb-1.5">
                        + {{ $addon['name'] }} <span class="text-slate-500 font-normal">(sekarang {{ $rupiah($addon['price']) }})</span>
                    </label>
                    <input id="addon-{{ $addon['slug'] }}" name="addon_prices[{{ $addon['slug'] }}]" type="number" min="0" max="100000000" step="1000" required
                           value="{{ old('addon_prices.' . $addon['slug'], $addon['price']) }}"
                           class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                </div>
            @endforeach
        </div>
        <button class="mt-5 px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold hover:opacity-90 transition">Simpan Harga</button>
    </form>
</div>
@endsection
