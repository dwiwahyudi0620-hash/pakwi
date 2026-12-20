@extends('layouts.admin', ['title' => 'Kelola Tentang'])

@push('head')<style>[x-cloak]{display:none!important}</style>@endpush

@section('content')
<div class="grid lg:grid-cols-2 gap-6 items-start">
    <div class="space-y-6">
        {{-- Foto hero beranda --}}
        <div class="glass-card p-6 sm:p-8">
            <h2 class="text-lg font-bold text-white mb-1">Foto Profil / Hero Beranda</h2>
            <p class="text-sm text-slate-400 mb-4">Foto ini tampil besar di beranda. Foto kecil di navbar dan ikon aplikasi HP tidak ikut berubah.</p>
            <div class="flex flex-col sm:flex-row gap-5 items-start">
                @if (setting('profile_photo_url'))
                    <img id="foto-hero-saat-ini" src="{{ setting('profile_photo_url') }}" alt="Foto hero saat ini" class="w-36 aspect-[4/5] object-cover rounded-2xl border border-white/10">
                @endif
                <form method="POST" action="{{ route('admin.about.photo') }}" enctype="multipart/form-data" class="flex-1 w-full space-y-3">
                    @csrf
                    <label for="photo" class="flex items-center justify-center gap-2 w-full px-4 py-3 rounded-xl border border-dashed border-cyan-400/50 bg-cyan-500/10 text-cyan-200 font-semibold cursor-pointer hover:bg-cyan-500/20 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span id="photo-label">Pilih Foto (Browse)</span>
                    </label>
                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required class="sr-only"
                        onchange="const f=this.files[0]; if(f){document.getElementById('photo-label').textContent=f.name; const img=document.getElementById('foto-hero-saat-ini'); if(img){img.src=URL.createObjectURL(f);}}">
                    <p class="text-xs text-slate-500">JPG, PNG, atau WebP, maksimal 5 MB. Pratinjau tampil di kiri setelah memilih berkas.</p>
                    @error('photo')<p class="text-sm text-red-300">{{ $message }}</p>@enderror
                    <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold hover:opacity-90 transition">Simpan / Ganti Foto</button>
                </form>
            </div>
        </div>


        {{-- Info ringkas bawah foto --}}
        <div class="glass-card p-6 sm:p-8">
            <h2 class="text-lg font-bold text-white mb-1">Info Ringkas Bawah Foto</h2>
            <p class="text-sm text-slate-400 mb-4">Baris keterangan di bawah foto besar beranda (Bidang, Sejak, Pendidikan, dan seterusnya). Ubah label/nilai, tambah atau hapus baris, atur urutan dengan ↑ ↓, centang <span class="text-amber-300 font-semibold">Sorot</span> agar nilai berwarna kuning, hilangkan centang <span class="text-cyan-300 font-semibold">Tampil</span> untuk menyembunyikan baris.</p>
            <form method="POST" action="{{ route('admin.about.hero-info') }}" class="space-y-3">
                @csrf
                <div id="hero-info-rows" class="space-y-2">
                    @foreach ($heroInfo as $i => $info)
                    <div class="hero-info-row rounded-xl bg-white/5 border border-white/10 p-3 space-y-2">
                        <div class="flex flex-wrap gap-2">
                            <input name="items[{{ $i }}][label]" maxlength="60" value="{{ $info['label'] }}" placeholder="Label" class="w-32 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                            <input name="items[{{ $i }}][value]" maxlength="160" value="{{ $info['value'] }}" placeholder="Nilai" class="flex-1 min-w-44 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                        </div>
                        <div class="flex flex-wrap items-center gap-4 text-xs">
                            <label class="flex items-center gap-1.5 text-amber-300 font-semibold cursor-pointer"><input type="checkbox" name="items[{{ $i }}][highlight]" value="1" @checked($info['highlight']) class="rounded"> Sorot</label>
                            <label class="flex items-center gap-1.5 text-cyan-300 font-semibold cursor-pointer"><input type="checkbox" name="items[{{ $i }}][visible]" value="1" @checked($info['visible']) class="rounded"> Tampil</label>
                            <span class="ml-auto flex items-center gap-1">
                                <button type="button" onclick="heroInfoMove(this,-1)" class="px-2 py-1 rounded bg-white/10 text-white" title="Naik">↑</button>
                                <button type="button" onclick="heroInfoMove(this,1)" class="px-2 py-1 rounded bg-white/10 text-white" title="Turun">↓</button>
                                <button type="button" onclick="this.closest('.hero-info-row').remove()" class="px-2 py-1 rounded text-red-300">Hapus</button>
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                <template id="hero-info-template">
                    <div class="hero-info-row rounded-xl bg-white/5 border border-white/10 p-3 space-y-2">
                        <div class="flex flex-wrap gap-2">
                            <input data-name="label" maxlength="60" placeholder="Label" class="w-32 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                            <input data-name="value" maxlength="160" placeholder="Nilai" class="flex-1 min-w-44 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                        </div>
                        <div class="flex flex-wrap items-center gap-4 text-xs">
                            <label class="flex items-center gap-1.5 text-amber-300 font-semibold cursor-pointer"><input type="checkbox" data-name="highlight" value="1" class="rounded"> Sorot</label>
                            <label class="flex items-center gap-1.5 text-cyan-300 font-semibold cursor-pointer"><input type="checkbox" data-name="visible" value="1" checked class="rounded"> Tampil</label>
                            <span class="ml-auto flex items-center gap-1">
                                <button type="button" onclick="heroInfoMove(this,-1)" class="px-2 py-1 rounded bg-white/10 text-white" title="Naik">↑</button>
                                <button type="button" onclick="heroInfoMove(this,1)" class="px-2 py-1 rounded bg-white/10 text-white" title="Turun">↓</button>
                                <button type="button" onclick="this.closest('.hero-info-row').remove()" class="px-2 py-1 rounded text-red-300">Hapus</button>
                            </span>
                        </div>
                    </div>
                </template>
                <div class="flex flex-wrap gap-3 pt-1">
                    <button type="button" onclick="heroInfoAdd()" class="px-4 py-2.5 rounded-xl bg-white/10 text-sm font-semibold text-white">+ Tambah Baris</button>
                    <button class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold hover:opacity-90 transition">Simpan Info Ringkas</button>
                </div>
            </form>
            <script>
                function heroInfoRenumber(){document.querySelectorAll('#hero-info-rows .hero-info-row').forEach(function(row,i){row.querySelectorAll('input').forEach(function(inp){var key=inp.dataset.name||((inp.name.match(/\[(label|value|highlight|visible)\]$/)||[])[1]);if(key){inp.name='items['+i+']['+key+']';inp.dataset.name=key;}});});}
                function heroInfoMove(btn,dir){var row=btn.closest('.hero-info-row');var sib=dir<0?row.previousElementSibling:row.nextElementSibling;if(!sib)return;if(dir<0){row.parentNode.insertBefore(row,sib);}else{row.parentNode.insertBefore(sib,row);}heroInfoRenumber();}
                function heroInfoAdd(){var tpl=document.getElementById('hero-info-template');document.getElementById('hero-info-rows').appendChild(tpl.content.cloneNode(true));heroInfoRenumber();}
            </script>
        </div>

        {{-- Bio --}}
        <div class="glass-card p-6 sm:p-8">
            <h2 class="text-lg font-bold text-white mb-4">Bio &amp; Peran</h2>
            <form method="POST" action="{{ route('admin.about.bio') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1.5">Bio</label>
                    <textarea name="about_bio" rows="8" required maxlength="5000" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">{{ old('about_bio', setting('about_bio')) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1.5">Peran &amp; jabatan <span class="text-slate-500 font-normal">(pisahkan dengan |)</span></label>
                    <textarea name="about_roles" rows="3" maxlength="1000" class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">{{ old('about_roles', setting('about_roles')) }}</textarea>
                </div>
                <details>
                    <summary class="text-sm text-slate-400 cursor-pointer">Lanjutan: alamat foto (URL)</summary>
                    <input name="profile_photo_url" type="text" maxlength="255" value="{{ old('profile_photo_url', setting('profile_photo_url')) }}" placeholder="/images/foto-profil.jpg atau https://…/foto.jpg" class="mt-2 w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                </details>
                <button class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold hover:opacity-90 transition">Simpan Bio</button>
            </form>
        </div>
    </div>

    <div class="space-y-6">
        {{-- Linimasa --}}
        <div class="glass-card p-6">
            <h2 class="text-lg font-bold text-white mb-1">Linimasa</h2>
            <p class="text-sm text-slate-400 mb-4">Tekan <span class="text-cyan-300 font-semibold">Edit</span> pada baris untuk mengubah tahun, judul, atau keterangan.</p>
            <ul class="space-y-2 text-sm mb-5">
                @foreach ($timeline as $item)
                    <li class="rounded-lg bg-white/5 px-3 py-2" x-data="{ edit: false }">
                        <div class="flex items-center justify-between gap-3" x-show="!edit">
                            <span><span class="font-mono text-cyan-300">{{ $item->year }}</span> · <span class="text-white">{{ $item->title }}</span>
                            @if ($item->description)<span class="block text-slate-400 text-xs mt-0.5">{{ $item->description }}</span>@endif</span>
                            <span class="flex items-center gap-3 shrink-0">
                                <button type="button" @click="edit = true" class="text-cyan-300 text-xs font-semibold px-2 py-1">Edit</button>
                                <form method="POST" action="{{ route('admin.about.timeline.destroy', $item) }}" onsubmit="return confirm('Hapus item linimasa ini?')">@csrf @method('DELETE')<button class="text-red-300 text-xs px-1 py-1">Hapus</button></form>
                            </span>
                        </div>
                        <form method="POST" action="{{ route('admin.about.timeline.update', $item) }}" class="flex flex-wrap gap-2" x-show="edit" x-cloak>
                            @csrf @method('PUT')
                            <input name="year" required maxlength="20" value="{{ $item->year }}" placeholder="Tahun" class="w-24 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white text-sm">
                            <input name="title" required maxlength="200" value="{{ $item->title }}" placeholder="Judul" class="flex-1 min-w-40 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white text-sm">
                            <input name="description" maxlength="500" value="{{ $item->description }}" placeholder="Keterangan (opsional)" class="flex-1 min-w-40 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white text-sm">
                            <button class="px-4 py-2 rounded-lg bg-cyan-600 text-sm font-bold text-white">Simpan</button>
                            <button type="button" @click="edit = false" class="px-4 py-2 rounded-lg bg-white/10 text-sm font-semibold text-white">Batal</button>
                        </form>
                    </li>
                @endforeach
            </ul>
            <form method="POST" action="{{ route('admin.about.timeline.store') }}" class="flex flex-wrap gap-2">
                @csrf
                <input name="year" required maxlength="20" placeholder="Tahun" class="w-24 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <input name="title" required maxlength="200" placeholder="Judul" class="flex-1 min-w-40 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <input name="description" maxlength="500" placeholder="Keterangan (opsional)" class="flex-1 min-w-40 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <button class="px-4 py-2 rounded-lg bg-white/10 text-sm font-semibold text-white">+ Tambah</button>
            </form>
        </div>

        {{-- Keahlian --}}
        <div class="glass-card p-6">
            <h2 class="text-lg font-bold text-white mb-4">Keahlian</h2>
            <ul class="space-y-2 text-sm mb-5">
                @foreach ($skills as $skill)
                    <li class="rounded-lg bg-white/5 px-3 py-2" x-data="{ edit: false }">
                        <div class="flex items-center justify-between gap-3" x-show="!edit">
                            <span class="text-white">{{ $skill->name }}@if ($skill->category) <span class="text-slate-500">— {{ $skill->category }}</span>@endif</span>
                            <span class="flex items-center gap-3 shrink-0">
                                <button type="button" @click="edit = true" class="text-cyan-300 text-xs font-semibold px-2 py-1">Edit</button>
                                <form method="POST" action="{{ route('admin.about.skill.destroy', $skill) }}" onsubmit="return confirm('Hapus keahlian ini?')">@csrf @method('DELETE')<button class="text-red-300 text-xs px-1 py-1">Hapus</button></form>
                            </span>
                        </div>
                        <form method="POST" action="{{ route('admin.about.skill.update', $skill) }}" class="flex flex-wrap gap-2" x-show="edit" x-cloak>
                            @csrf @method('PUT')
                            <input name="name" required maxlength="150" value="{{ $skill->name }}" placeholder="Keahlian" class="flex-1 min-w-40 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white text-sm">
                            <input name="category" maxlength="80" value="{{ $skill->category }}" placeholder="Kategori" class="w-32 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white text-sm">
                            <button class="px-4 py-2 rounded-lg bg-cyan-600 text-sm font-bold text-white">Simpan</button>
                            <button type="button" @click="edit = false" class="px-4 py-2 rounded-lg bg-white/10 text-sm font-semibold text-white">Batal</button>
                        </form>
                    </li>
                @endforeach
            </ul>
            <form method="POST" action="{{ route('admin.about.skill.store') }}" class="flex flex-wrap gap-2">
                @csrf
                <input name="name" required maxlength="150" placeholder="Keahlian baru" class="flex-1 min-w-40 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <input name="category" maxlength="80" placeholder="Kategori" class="w-32 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <button class="px-4 py-2 rounded-lg bg-white/10 text-sm font-semibold text-white">+ Tambah</button>
            </form>
        </div>

        {{-- Sertifikasi --}}
        <div class="glass-card p-6">
            <h2 class="text-lg font-bold text-white mb-4">Sertifikasi</h2>
            <ul class="space-y-2 text-sm mb-5">
                @foreach ($certifications as $cert)
                    <li class="rounded-lg bg-white/5 px-3 py-2" x-data="{ edit: false }">
                        <div class="flex items-center justify-between gap-3" x-show="!edit">
                            <span><span class="text-white">{{ $cert->name }}</span> <span class="text-slate-500">— {{ $cert->issuer }} {{ $cert->year }}</span></span>
                            <span class="flex items-center gap-3 shrink-0">
                                <button type="button" @click="edit = true" class="text-cyan-300 text-xs font-semibold px-2 py-1">Edit</button>
                                <form method="POST" action="{{ route('admin.about.certification.destroy', $cert) }}" onsubmit="return confirm('Hapus sertifikasi ini?')">@csrf @method('DELETE')<button class="text-red-300 text-xs px-1 py-1">Hapus</button></form>
                            </span>
                        </div>
                        <form method="POST" action="{{ route('admin.about.certification.update', $cert) }}" class="flex flex-wrap gap-2" x-show="edit" x-cloak>
                            @csrf @method('PUT')
                            <input name="name" required maxlength="200" value="{{ $cert->name }}" placeholder="Nama sertifikasi" class="flex-1 min-w-40 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white text-sm">
                            <input name="issuer" maxlength="150" value="{{ $cert->issuer }}" placeholder="Penerbit" class="w-36 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white text-sm">
                            <input name="year" maxlength="20" value="{{ $cert->year }}" placeholder="Tahun" class="w-20 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white text-sm">
                            <button class="px-4 py-2 rounded-lg bg-cyan-600 text-sm font-bold text-white">Simpan</button>
                            <button type="button" @click="edit = false" class="px-4 py-2 rounded-lg bg-white/10 text-sm font-semibold text-white">Batal</button>
                        </form>
                    </li>
                @endforeach
            </ul>
            <form method="POST" action="{{ route('admin.about.certification.store') }}" class="flex flex-wrap gap-2">
                @csrf
                <input name="name" required maxlength="200" placeholder="Nama sertifikasi" class="flex-1 min-w-40 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <input name="issuer" maxlength="150" placeholder="Penerbit" class="w-36 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <input name="year" maxlength="20" placeholder="Tahun" class="w-20 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-white placeholder:text-slate-500 text-sm">
                <button class="px-4 py-2 rounded-lg bg-white/10 text-sm font-semibold text-white">+ Tambah</button>
            </form>
        </div>
    </div>
</div>
@endsection
