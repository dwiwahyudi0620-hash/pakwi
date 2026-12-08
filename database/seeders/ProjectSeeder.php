<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $apps = [
            [
                'title' => 'Duel Python KKA X',
                'category' => 'Game',
                'description' => 'Game duel Python 2 pemain/kelompok + tantangan online, dengan registrasi dan papan peringkat.',
                'url' => 'https://askala44.sman2mojokerto.sch.id/duel/',
                'year' => '2026', 'role' => 'Pengembang',
                'tech' => 'Python, SQLite, PWA',
                'impact' => '82 soal terverifikasi; dipakai siswa kelas X untuk latihan KKA',
                'status' => 'online', 'platform' => 'Web (PWA)', 'featured' => true, 'sort_order' => 1,
                'icon' => 'game',
            ],
            [
                'title' => 'Latihan ASAS KKA X',
                'category' => 'Belajar',
                'description' => '118 soal paralel + materi + simulasi 40 soal/90 menit untuk persiapan ASAS KKA kelas X.',
                'url' => 'https://askala44.sman2mojokerto.sch.id/latihan-kka-x/',
                'year' => '2026', 'role' => 'Pengembang',
                'tech' => 'Python, PWA',
                'impact' => '118 soal paralel (bukan soal ujian asli)',
                'status' => 'online', 'platform' => 'Web (PWA)', 'featured' => true, 'sort_order' => 2,
                'icon' => 'book',
            ],
            [
                'title' => 'Latihan ASAS Informatika XII',
                'category' => 'Belajar',
                'description' => '244 soal paralel + materi + simulasi 50 soal/90 menit untuk persiapan ASAS Informatika kelas XII.',
                'url' => 'https://askala44.sman2mojokerto.sch.id/latihan-informatika-xii/',
                'year' => '2026', 'role' => 'Pengembang',
                'tech' => 'Python, PWA',
                'impact' => '244 soal paralel (bukan soal ujian asli)',
                'status' => 'online', 'platform' => 'Web (PWA)', 'featured' => true, 'sort_order' => 3,
                'icon' => 'book',
            ],
            [
                'title' => 'ASKALA44 / ISDICENT 2027',
                'category' => 'Lomba',
                'description' => 'Situs lomba IESTOUR, IOC, dan IEFEST — Inscada Series, 23–24 Januari 2027 di SMAN 2 Kota Mojokerto.',
                'url' => 'https://askala44.sman2mojokerto.sch.id/',
                'year' => '2026', 'role' => 'Pengelola',
                'tech' => 'Laravel',
                'impact' => 'Lomba jenjang SMP/MTs & SMA/SMK se-Indonesia',
                'status' => 'online', 'platform' => 'Web', 'featured' => true, 'sort_order' => 4,
                'icon' => 'trophy',
            ],
            [
                'title' => 'Catatan Pak Wi',
                'category' => 'Administrasi',
                'description' => 'Aplikasi catatan pribadi: Markdown, kategori, pengingat, lampiran, PWA, dan API.',
                'url' => 'https://github.com/dwiwahyudi0620-hash/laravel-catatan',
                'repo_url' => 'https://github.com/dwiwahyudi0620-hash/laravel-catatan',
                'year' => '2026', 'role' => 'Pengembang',
                'tech' => 'Laravel, SQLite, PWA',
                'impact' => '108 catatan terkelola',
                'status' => 'internal', 'platform' => 'Web (PWA)', 'featured' => false, 'sort_order' => 5,
                'icon' => 'note',
            ],
            [
                'title' => 'SoalAI',
                'category' => 'Belajar',
                'description' => 'Aplikasi pembuat soal berbantuan AI (Laravel + Gemini) beserta modul pelatihan 2 hari.',
                'url' => null,
                'year' => '2026', 'role' => 'Pengembang',
                'tech' => 'Laravel, Gemini AI',
                'impact' => 'Ekspor DOCX + Moodle XML',
                'status' => 'development', 'platform' => 'Web', 'featured' => false, 'sort_order' => 6,
                'icon' => 'spark',
            ],
            [
                'title' => 'OJ SMANDA',
                'category' => 'Belajar',
                'description' => 'Online judge + platform latihan untuk tim OSN SMAN 2 Kota Mojokerto.',
                'url' => null,
                'year' => '2026', 'role' => 'Pengembang',
                'tech' => 'Python',
                'impact' => 'Pembinaan tim OSN sekolah',
                'status' => 'internal', 'platform' => 'Web', 'featured' => false, 'sort_order' => 7,
                'icon' => 'code',
            ],
            [
                'title' => 'Labkom Control',
                'category' => 'Administrasi',
                'description' => 'Aplikasi kontrol laboratorium komputer sekolah (v1.1.0).',
                'url' => null,
                'year' => '2026', 'role' => 'Pengembang',
                'tech' => 'Desktop/Server',
                'impact' => 'Manajemen lab komputer',
                'status' => 'internal', 'platform' => 'Desktop', 'featured' => false, 'sort_order' => 8,
                'icon' => 'monitor',
            ],
            [
                'title' => 'ExAdmind',
                'category' => 'Ujian',
                'description' => 'Aplikasi web monitoring ujian: dashboard, monitoring, absensi, dan rekap.',
                'url' => 'http://exadmind.msi-online.id',
                'year' => '2025', 'role' => 'Pengembang',
                'tech' => 'Laravel',
                'impact' => 'Monitoring ujian sekolah',
                'status' => 'online', 'platform' => 'Web', 'featured' => false, 'sort_order' => 9,
                'icon' => 'monitor',
            ],
            [
                'title' => 'SIMPEL-Digi',
                'category' => 'Administrasi',
                'description' => 'Sistem informasi dan monitoring pembelajaran SMAN 2 Kota Mojokerto.',
                'url' => 'http://elearning.sman2mojokerto.sch.id:2403',
                'year' => '2025', 'role' => 'Project Manager',
                'tech' => 'Laravel',
                'impact' => 'Monitoring pembelajaran sekolah',
                'status' => 'online', 'platform' => 'Web', 'featured' => false, 'sort_order' => 10,
                'icon' => 'chart',
            ],
            [
                'title' => 'E-learning SMAN 2',
                'category' => 'Belajar',
                'description' => 'Moodle sekolah — media pembelajaran daring SMAN 2 Kota Mojokerto.',
                'url' => 'https://elearning.sman2mojokerto.sch.id/',
                'year' => '2024', 'role' => 'Pengelola',
                'tech' => 'Moodle',
                'impact' => 'Pembelajaran daring seluruh siswa',
                'status' => 'online', 'platform' => 'Web', 'featured' => false, 'sort_order' => 11,
                'icon' => 'book',
            ],
            [
                'title' => 'CBT SMANDA',
                'category' => 'Ujian',
                'description' => 'Ujian berbasis komputer (Moodle) untuk ASAS dan penilaian sumatif sekolah.',
                'url' => 'http://elearning.sman2mojokerto.sch.id:8153/',
                'year' => '2025', 'role' => 'Pengelola',
                'tech' => 'Moodle',
                'impact' => 'ASAS 2026: 1.272 siswa',
                'status' => 'online', 'platform' => 'Web', 'featured' => false, 'sort_order' => 12,
                'icon' => 'exam',
            ],
        ];

        foreach ($apps as $row) {
            Project::updateOrCreate(
                ['slug' => Str::slug($row['title'])],
                array_merge($row, ['kind' => 'app', 'slug' => Str::slug($row['title'])])
            );
        }

        $portfolio = [
            [
                'title' => 'SIMPELDIGI — Monitoring Pembelajaran',
                'category' => 'Aplikasi Sekolah',
                'description' => 'Sistem informasi dan monitoring pembelajaran SMAN 2 Kota Mojokerto: memantau aktivitas e-learning, CBT, dan perangkat ujian dalam satu dasbor.',
                'body' => "SIMPELDIGI adalah aplikasi sistem informasi dan monitoring pembelajaran yang saya pimpin sebagai Project Manager pada 2025.\n\nAplikasi ini menjadi pusat kendali pembelajaran digital sekolah: memantau keaktifan e-learning Moodle, pelaksanaan CBT, serta kesiapan perangkat ujian — sehingga guru dan pimpinan dapat melihat kondisi pembelajaran secara real-time.",
                'url' => 'http://elearning.sman2mojokerto.sch.id:2403',
                'year' => '2025', 'role' => 'Project Manager',
                'tech' => 'Laravel, Moodle, Debian',
                'impact' => 'Dipakai untuk monitoring pembelajaran SMAN 2',
                'status' => 'online', 'featured' => true, 'sort_order' => 1, 'icon' => 'chart',
            ],
            [
                'title' => 'PUNGGAWA — Satpol PP Kota Mojokerto',
                'category' => 'Sistem Pemerintah',
                'description' => 'Aplikasi untuk Satpol PP Kota Mojokerto, dibangun sebagai Project Manager & Sistem Analis.',
                'body' => "PUNGGAWA adalah aplikasi yang saya bangun bersama tim untuk Satpol PP Kota Mojokerto pada 2021, sebagai Project Manager & Sistem Analis.\n\nProyek ini menjadi bukti bahwa keahlian teknologi pendidikan juga berdampak di layanan pemerintah kota.",
                'url' => null,
                'year' => '2021', 'role' => 'Project Manager & Sistem Analis',
                'tech' => 'Web',
                'impact' => 'Dipakai Satpol PP Kota Mojokerto',
                'status' => 'internal', 'featured' => true, 'sort_order' => 2, 'icon' => 'shield',
            ],
            [
                'title' => 'SICUPANG — Perpustakaan Kota Mojokerto',
                'category' => 'Sistem Pemerintah',
                'description' => 'Aplikasi perpustakaan Kota Mojokerto, dibangun sebagai Project Manager & Sistem Analis.',
                'body' => "SICUPANG adalah aplikasi perpustakaan Kota Mojokerto yang saya bangun pada 2020 sebagai Project Manager & Sistem Analis.",
                'url' => null,
                'year' => '2020', 'role' => 'Project Manager & Sistem Analis',
                'tech' => 'Web',
                'impact' => 'Dipakai Perpustakaan Kota Mojokerto',
                'status' => 'internal', 'featured' => false, 'sort_order' => 3, 'icon' => 'book',
            ],
            [
                'title' => 'Media Belajar Python KKA X',
                'category' => 'Media Belajar',
                'description' => 'Media belajar interaktif Python: 10 topik, game, asesmen, dan contoh program untuk kelas X.',
                'body' => "Media belajar interaktif untuk mata pelajaran Koding dan Kecerdasan Artifisial kelas X: 10 topik dengan penjelasan, contoh program, game, dan asesmen per topik.\n\nSoal latihan dibuat paralel dengan bank soal ujian — mirip, bukan sama — agar siswa berlatih tanpa membocorkan soal ujian.",
                'url' => null,
                'year' => '2026', 'role' => 'Pengembang',
                'tech' => 'Web Interaktif',
                'impact' => 'Dipakai siswa KKA kelas X SMAN 2',
                'status' => 'online', 'featured' => true, 'sort_order' => 4, 'icon' => 'code',
            ],
            [
                'title' => 'Bank Soal SAS SD + Web Belajar Interaktif',
                'category' => 'Media Belajar',
                'description' => '1.000 soal SAS SD Kelas IV & VI (10 mapel) beserta 2 web belajar interaktif.',
                'body' => "Bank soal SAS SD Kelas IV dan VI: 1.000 soal (500 per kelas, 50 per mapel: PG, multi-respons, isian, dan benar/salah) beserta dua web belajar interaktif dengan materi, game, dan simulasi.",
                'url' => null,
                'year' => '2026', 'role' => 'Pengembang',
                'tech' => 'Web Interaktif',
                'impact' => '1.000 soal + 2 web belajar',
                'status' => 'online', 'featured' => false, 'sort_order' => 5, 'icon' => 'book',
            ],
            [
                'title' => 'MGMP Informatika Kota Mojokerto',
                'category' => 'Pelatihan/Komunitas',
                'description' => 'Komunitas guru Informatika/TIK se-Kota Mojokerto — berbagi materi, bank soal, dan praktik baik.',
                'body' => "Sebagai Ketua MGMP Informatika/TIK Kota Mojokerto sejak 2017, saya mengoordinasikan komunitas guru Informatika dan TIK se-kota: berbagi materi ajar, bank soal, serta praktik baik pembelajaran.",
                'url' => null,
                'year' => '2017', 'role' => 'Ketua',
                'tech' => 'Komunitas',
                'impact' => 'Guru Informatika/TIK se-Kota Mojokerto',
                'status' => 'online', 'featured' => false, 'sort_order' => 6, 'icon' => 'users',
            ],
            [
                'title' => 'DPW AGTIKNAS Jawa Timur',
                'category' => 'Pelatihan/Komunitas',
                'description' => 'Kepengurusan wilayah Asosiasi Guru TIK Nasional (AGTIKNAS) Jawa Timur.',
                'body' => "Sebagai Ketua DPW AGTIKNAS Jawa Timur sejak 2025, saya memimpin jejaring guru TIK se-Jawa Timur dalam pengembangan kompetensi dan kolaborasi antarsekolah.",
                'url' => null,
                'year' => '2025', 'role' => 'Ketua DPW',
                'tech' => 'Komunitas',
                'impact' => 'Guru TIK se-Jawa Timur',
                'status' => 'online', 'featured' => false, 'sort_order' => 7, 'icon' => 'users',
            ],
        ];

        foreach ($portfolio as $row) {
            Project::updateOrCreate(
                ['slug' => Str::slug($row['title'])],
                array_merge($row, ['kind' => 'portfolio', 'slug' => Str::slug($row['title'])])
            );
        }
    }
}
