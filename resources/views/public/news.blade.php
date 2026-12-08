@extends('layouts.public')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <p class="text-xs font-mono tracking-widest text-cyan-300 uppercase">Berita</p>
    <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Berita &amp; Kegiatan</h1>
    <p class="mt-2 text-slate-400 max-w-2xl">Kabar terbaru seputar aplikasi, kegiatan sekolah, dan komunitas pendidikan.</p>

    <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($posts as $post)
            @include('partials.post-card', ['post' => $post])
        @empty
            <p class="text-slate-400 col-span-full">Belum ada berita yang diterbitkan.</p>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $posts->links() }}
    </div>
</div>
@endsection
