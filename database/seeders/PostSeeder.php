<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Tiga Aplikasi Latihan ASAS dan Duel Python KKA X Kini Online',
                'category' => 'Rilis Aplikasi',
                'status' => 'published',
                'published_at' => '2026-12-06 15:00:00',
                'author' => 'Dwi Wahyudi',
                'excerpt' => 'Latihan ASAS KKA X (118 soal), Latihan ASAS Informatika XII (244 soal), dan Duel Python KKA X (82 soal) kini dapat diakses siswa melalui tautan aman HTTPS.',
                'body' => "Tiga aplikasi latihan untuk menghadapi ASAS 2026/2027 kini sudah online dan dapat diakses siswa SMAN 2 Kota Mojokerto.\n\nLatihan ASAS KKA X berisi 118 soal paralel beserta materi dan simulasi 40 soal dalam 90 menit. Latihan ASAS Informatika XII berisi 244 soal paralel dengan simulasi 50 soal dalam 90 menit. Sementara itu, Duel Python KKA X adalah game duel dua pemain dengan 82 soal terverifikasi, dilengkapi registrasi, papan peringkat, tantangan async, dan duel online real-time.\n\nSoal-soal latihan ini dibuat paralel dengan bank soal ujian — mirip, bukan sama — sesuai prinsip yang saya pegang: latihan harus membantu siswa belajar tanpa membocorkan soal ujian.\n\nKetiga aplikasi dapat dibuka langsung dari halaman Aplikasi di website ini, tanpa perlu login untuk berlatih.",
                'hashtags' => '#ASAS2026 #KKA #Informatika #SMANDA #LatihanSoal',
            ],
            [
                'title' => 'Wisudawan Terbaik S2 FEB Universitas Negeri Malang',
                'category' => 'Prestasi',
                'status' => 'published',
                'published_at' => '2026-11-28 12:00:00',
                'author' => 'Dwi Wahyudi',
                'excerpt' => 'Lulus S2 Pendidikan Bisnis FEB Universitas Negeri Malang sebagai Wisudawan Terbaik Periode 139 dengan IPK 4,00.',
                'body' => "Alhamdulillah, saya menyelesaikan studi S2 Pendidikan Bisnis di Fakultas Ekonomi dan Bisnis Universitas Negeri Malang sebagai Wisudawan Terbaik jenjang S2 FEB Periode 139, dengan IPK 4,00.\n\nWisuda dilaksanakan pada 28 November 2026. Ilmu yang saya peroleh selama studi saya terapkan langsung dalam pengelolaan pembelajaran dan pengembangan sistem di sekolah — karena bagi saya, pendidikan yang baik adalah yang kembali bermanfaat bagi siswa.",
                'hashtags' => '#Wisuda #S2 #UM #PendidikanBisnis',
            ],
            [
                'title' => 'ASKALA44 / ISDICENT 2027: Pendaftaran Batch 2 Dibuka',
                'category' => 'Lomba',
                'status' => 'draft',
                'published_at' => null,
                'author' => 'Dwi Wahyudi',
                'excerpt' => 'Lomba ISDICENT 2027 (IESTOUR, IOC, IEFEST) akan digelar 23–24 Januari 2027 di SMAN 2 Kota Mojokerto untuk jenjang SMP/MTs dan SMA/SMK.',
                'body' => "ASKALA44 / ISDICENT 2027 — 'The Magical of Cosmic' — akan digelar pada 23–24 Januari 2027 di SMAN 2 Kota Mojokerto, untuk jenjang SMP/MTs dan SMA/SMK.\n\nTiga portal kompetisi: IESTOUR, IOC, dan IEFEST. Batas akhir pendaftaran IEFEST dan IESTOUR 9 Januari 2027, sedangkan IOC 20 Januari 2027.\n\nInformasi lengkap dan pendaftaran tersedia di situs ASKALA44.",
                'hashtags' => '#ASKALA44 #ISDICENT2027 #Lomba #SMANDA',
            ],
        ];

        foreach ($posts as $row) {
            Post::updateOrCreate(
                ['slug' => Str::slug($row['title'])],
                array_merge($row, ['slug' => Str::slug($row['title'])])
            );
        }
    }
}
