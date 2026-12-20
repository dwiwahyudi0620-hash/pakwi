<?php

/*
|--------------------------------------------------------------------------
| Layanan Web Portofolio Guru & Dosen
|--------------------------------------------------------------------------
|
| Semua harga, paket, dan teks penawaran halaman /portofolio-guru-dosen
| diatur dari berkas ini sebagai nilai awal (fallback). Harga paket dan
| tambahan dapat diubah admin lewat dashboard /admin/jasa-portofolio;
| nilai di database (settings) menimpa angka 'price' di berkas ini.
|
*/

return [

    'title' => 'Web Portofolio Guru & Dosen',
    'meta_description' => 'Jasa pembuatan web portofolio untuk guru dan dosen: profil, karya, materi ajar, publikasi, dan Tridarma dalam satu tautan profesional. Domain sendiri, tampil baik di HP, dibantu pengisian konten awal.',

    'hero' => [
        'badge' => 'LAYANAN UNTUK GURU · DOSEN · TUTOR · TRAINER',
        'heading' => 'Web Portofolio Guru & Dosen',
        'subheading' => 'Satu tautan profesional untuk profil, karya, materi, dan publikasi Anda — siap dibagikan ke siswa, mahasiswa, panitia, dan mitra.',
        'note' => 'Dibuat oleh guru yang juga pengembang aplikasi: struktur isinya mengikuti kebutuhan nyata pendidik, bukan template umum yang harus diakali.',
    ],

    'audiences' => [
        [
            'icon' => '🎓',
            'title' => 'Guru',
            'text' => 'Profil mengajar, mata pelajaran, pengalaman, sertifikasi, materi ajar, dan galeri kegiatan dalam satu alamat yang mudah dibagikan ke siswa dan wali murid.',
        ],
        [
            'icon' => '🏛️',
            'title' => 'Dosen',
            'text' => 'Profil akademik, Tridarma Perguruan Tinggi, publikasi, serta tautan Google Scholar, SINTA, dan ORCID yang terhubung rapi untuk keperluan akreditasi dan kemitraan.',
        ],
        [
            'icon' => '🧑‍🏫',
            'title' => 'Tutor & Trainer',
            'text' => 'Layanan kelas atau pelatihan, jadwal, keahlian, dan formulir kontak agar calon peserta dan panitia mudah menghubungi Anda.',
        ],
    ],

    'features' => [
        ['title' => 'Profil & foto profesional', 'text' => 'Nama, gelar, jabatan, institusi, dan foto dalam tampilan yang rapi dan berwibawa.'],
        ['title' => 'Pengalaman & pendidikan', 'text' => 'Riwayat mengajar, riwayat pendidikan, dan jabatan organisasi dalam garis waktu yang mudah dibaca.'],
        ['title' => 'Keahlian & sertifikasi', 'text' => 'Bidang keahlian, sertifikat pendidik, dan pelatihan yang pernah diikuti.'],
        ['title' => 'Materi ajar', 'text' => 'Daftar materi, modul, atau tautan bahan ajar yang bisa diakses siswa dan mahasiswa.'],
        ['title' => 'Publikasi & profil akademik', 'text' => 'Daftar publikasi dengan tautan Google Scholar, SINTA, dan ORCID (khusus dosen).'],
        ['title' => 'Tridarma Perguruan Tinggi', 'text' => 'Bagian khusus pendidikan, penelitian, dan pengabdian kepada masyarakat (khusus dosen).'],
        ['title' => 'Galeri kegiatan', 'text' => 'Foto kegiatan mengajar, pelatihan, seminar, dan pengabdian.'],
        ['title' => 'Bagian testimoni', 'text' => 'Ruang testimoni siap diisi dari siswa, mahasiswa, atau mitra Anda.'],
        ['title' => 'Formulir & tautan kontak', 'text' => 'Pengunjung bisa menghubungi Anda lewat formulir kontak dan tautan WhatsApp milik Anda sendiri.'],
        ['title' => 'Domain sendiri (opsional)', 'text' => 'Alamat memakai nama Anda sendiri, misalnya namaanda.my.id, terdaftar atas nama Anda.'],
        ['title' => 'Tampil baik di HP', 'text' => 'Tampilan menyesuaikan layar HP, tablet, dan komputer; ringan dibuka.'],
        ['title' => 'Bantuan pengisian konten awal', 'text' => 'Anda cukup mengirim CV dan foto; konten awal disusunkan dan Anda tinggal menyetujui.'],
        ['title' => 'Panduan pengelolaan', 'text' => 'Panduan singkat cara memperbarui isi website setelah serah terima.'],
    ],

    'styles' => [
        [
            'name' => 'Akademik Elegan',
            'desc' => 'Warna tenang dan tipografi klasik. Cocok untuk dosen dan guru yang ingin tampil formal dan berwibawa.',
            'palette' => ['#0f2a4a', '#c9a227', '#f5f1e6'],
            'mock' => 'akademik',
        ],
        [
            'name' => 'Modern Bersih',
            'desc' => 'Banyak ruang kosong, teks besar dan jelas. Cocok untuk guru dan tutor yang ingin tampil ringkas dan profesional.',
            'palette' => ['#0ea5e9', '#0f172a', '#f8fafc'],
            'mock' => 'modern',
        ],
        [
            'name' => 'Kreatif Berwarna',
            'desc' => 'Warna berani dan kartu-kartu cerah. Cocok untuk pengajar muda, kreator materi, dan trainer.',
            'palette' => ['#7c3aed', '#f59e0b', '#fdf4ff'],
            'mock' => 'kreatif',
        ],
    ],

    // Versi gratis platform mandiri Pakwi Portofolio (daftar sendiri).
    'free' => [
        'badge' => 'VERSI GRATIS — DAFTAR SENDIRI',
        'title' => 'Mulai gratis, tanpa kartu kredit',
        'text' => 'Belum perlu paket jasa? Buat portofolio Anda sendiri di platform Pakwi Portofolio: daftar gratis, pilih template, alamat pakwi.my.id/p/namaanda langsung aktif, lalu edit isi sendiri dari HP. Semua fitur terbuka di versi gratis — yang dibatasi hanya jumlahnya.',
        'points' => [
            '2 portofolio, 3 kelas, dan 30 siswa',
            '18 template orisinal, semuanya terbuka (tidak dikunci paket berbayar)',
            'Alamat pakwi.my.id/p/namaanda + QR code + ekspor CV/PDF',
            'Formulir pendaftaran siswa, jadwal kelas, presensi, dan catatan SPP',
            'Materi terkunci khusus siswa, analitik kunjungan, dan direktori pengajar',
            'AI Bio dengan kunci Gemini Anda sendiri + editor tim per portofolio',
        ],
        'comparison_title' => 'Pakwi Gratis vs layanan sejenis (gratis)',
        'comparison' => [
            ['label' => 'Portofolio', 'pakwi' => '2', 'other' => '1'],
            ['label' => 'Kelas', 'pakwi' => '3', 'other' => '1'],
            ['label' => 'Siswa', 'pakwi' => '30', 'other' => '5'],
            ['label' => 'Template', 'pakwi' => '18 template, semua terbuka', 'other' => '17 template'],
            ['label' => 'Alamat portofolio', 'pakwi' => 'pakwi.my.id/p/namaanda', 'other' => 'Subdomain layanan'],
            ['label' => 'QR code & CV/PDF', 'pakwi' => 'Ada', 'other' => 'Ada'],
            ['label' => 'Presensi & catatan SPP', 'pakwi' => 'Ada', 'other' => 'Ada'],
            ['label' => 'Materi terkunci khusus siswa', 'pakwi' => 'Ada', 'other' => 'Tidak termasuk'],
            ['label' => 'Analitik kunjungan', 'pakwi' => 'Ada', 'other' => 'Tidak termasuk'],
            ['label' => 'Direktori pengajar', 'pakwi' => 'Ada (opsional)', 'other' => 'Tidak termasuk'],
            ['label' => 'AI Bio (kunci sendiri) & editor tim', 'pakwi' => 'Ada', 'other' => 'Tidak termasuk'],
        ],
        'comparison_note' => 'Perbandingan berdasarkan penawaran gratis layanan sejenis yang umum ditemui per Desember 2026; fitur dan batas layanan lain dapat berubah sewaktu-waktu. Batas Pakwi Gratis di atas adalah batas yang benar-benar ditegakkan sistem.',
        'note' => 'Paket jasa dibantu di bawah tetap tersedia bila Anda ingin dibantu pengisian konten dari CV dan memakai domain sendiri.',
        'cta_url' => 'https://pakwi.my.id/buat-portofolio/',
        'cta_label' => 'Buat Portofolio Gratis',
        'demo_url' => 'https://pakwi.my.id/p/bu-sari-contoh',
        'demo_label' => 'Lihat Demo (CONTOH)',
    ],

    'packages' => [
        [
            'slug' => 'dasar',
            'name' => 'Dasar',
            'price' => 499000,
            'period' => 'sekali bayar',
            'tagline' => 'Untuk guru dan tutor yang ingin mulai tampil profesional.',
            'featured' => false,
            'features' => [
                '1 halaman portofolio lengkap (profil, pengalaman, keahlian, galeri, kontak)',
                'Pilihan gaya: Akademik Elegan, Modern Bersih, atau Kreatif Berwarna',
                'Alamat subdomain + hosting tahun pertama',
                'Tampil baik di HP, tablet, dan komputer',
                'Bantuan pengisian konten awal dari CV Anda',
                'Formulir kontak',
                'Panduan pengelolaan singkat',
                'Estimasi pengerjaan 3–5 hari kerja setelah materi lengkap',
            ],
            'not_included' => 'Domain sendiri dan halaman terpisah belum termasuk (bisa ditambah kapan saja).',
        ],
        [
            'slug' => 'profesional',
            'name' => 'Profesional',
            'price' => 999000,
            'period' => 'sekali bayar',
            'tagline' => 'Untuk guru dan dosen yang ingin alamat dan isi yang lebih lengkap.',
            'featured' => true,
            'features' => [
                'Semua isi paket Dasar',
                'Multi-bagian: Beranda, Tentang, Materi/Karya, Galeri, Kontak',
                'Domain .my.id atas nama Anda, tahun pertama termasuk',
                'Hosting tahun pertama termasuk',
                'Bagian materi ajar dan testimoni siap isi',
                'Tautan media sosial dan WhatsApp Anda',
                'Bantuan pengisian konten awal lebih lengkap',
                'Estimasi pengerjaan 5–7 hari kerja setelah materi lengkap',
            ],
            'not_included' => 'Domain .com/.id dan versi dwibahasa tersedia sebagai tambahan.',
        ],
        [
            'slug' => 'premium-dosen',
            'name' => 'Premium Dosen',
            'price' => 1499000,
            'period' => 'sekali bayar',
            'tagline' => 'Untuk dosen dan akademisi dengan rekam jejak Tridarma dan publikasi.',
            'featured' => false,
            'features' => [
                'Semua isi paket Profesional',
                'Bagian Tridarma: pendidikan, penelitian, pengabdian',
                'Daftar publikasi + tautan Google Scholar, SINTA, dan ORCID',
                'Profil akademik disusun dari CV Anda, Anda tinggal menyetujui',
                'Domain .my.id atas nama Anda, tahun pertama termasuk',
                'Hosting tahun pertama termasuk',
                'Estimasi pengerjaan 7 hari kerja setelah materi lengkap',
            ],
            'not_included' => 'Versi dwibahasa (Indonesia–Inggris) tersedia sebagai tambahan terpisah.',
        ],
    ],

    'addons' => [
        ['slug' => 'domain-com', 'name' => 'Domain .com (tahun pertama)', 'price' => 250000, 'note' => 'pengganti .my.id, atas nama Anda'],
        ['slug' => 'dwibahasa', 'name' => 'Versi dwibahasa Indonesia–Inggris', 'price' => 500000, 'note' => 'cocok untuk akademisi berjejaring internasional'],
        ['slug' => 'halaman-tambahan', 'name' => 'Halaman tambahan', 'price' => 300000, 'note' => 'per halaman, misalnya berita atau daftar karya lengkap'],
    ],

    'terms' => [
        'Pembayaran: DP 50% saat pengerjaan dimulai, pelunasan saat website siap online.',
        'Perpanjangan tahun kedua dan seterusnya: domain + hosting mulai Rp250.000/tahun (tergantung domain yang dipilih), disampaikan jelas di awal tanpa biaya tersembunyi.',
        'Domain terdaftar atas nama Anda sendiri.',
        'Anda cukup mengirim CV, 2–3 foto, dan tautan karya/publikasi; sisanya disusunkan.',
        'Revisi tampilan dan isi selama masa pengerjaan termasuk dalam paket.',
        'Harga dapat berubah sewaktu-waktu; harga yang berlaku adalah harga saat DP dibayar.',
    ],

    // Platform mandiri SUDAH LIVE (14 Des 2026): Pakwi Portofolio.
    // Dua pilihan: buat sendiri gratis di platform, atau dibantu dibuatkan (paket di atas).
    'roadmap' => [
        'badge' => 'SUDAH LIVE — GRATIS',
        'title' => 'Buat sendiri gratis: Pakwi Portofolio',
        'text' => 'Sekarang Anda juga bisa membuat portofolio sendiri lewat platform Pakwi Portofolio: daftar gratis tanpa kartu kredit, pilih 1 dari 18 template khusus guru/dosen/tutor/trainer, alamat pakwi.my.id/p/namaanda langsung aktif, dan edit isi sendiri dari HP — tanpa perlu bisa membuat website. Versi gratis: 2 portofolio, 3 kelas, 30 siswa, semua fitur terbuka.',
        'points' => [
            '18 template orisinal, semua terbuka di versi gratis',
            'Alamat singkat pakwi.my.id/p/namaanda + QR code + ekspor CV',
            'Formulir pendaftaran siswa, jadwal kelas, presensi, dan catatan SPP',
            'Materi khusus siswa, analitik kunjungan, dan direktori pengajar',
        ],
        'note' => 'Pilih yang paling cocok: buat sendiri gratis di platform, atau paket jasa di atas bila ingin dibantu pengisian konten dari CV dan memakai domain sendiri.',
        'cta_url' => 'https://pakwi.my.id/buat-portofolio/',
        'cta_label' => 'Buat Portofolio Gratis Sekarang',
        'demo_url' => 'https://pakwi.my.id/p/bu-sari-contoh',
        'demo_label' => 'Lihat Demo (CONTOH)',
    ],

    'faqs' => [
        [
            'q' => 'Saya tidak bisa membuat website. Apakah tetap bisa?',
            'a' => 'Bisa. Anda cukup mengirim CV, foto, dan tautan karya atau publikasi. Konten awal disusunkan untuk Anda, lalu Anda menerima panduan singkat cara memperbarui isinya.',
        ],
        [
            'q' => 'Apakah alamat website memakai nama saya sendiri?',
            'a' => 'Paket Profesional dan Premium Dosen sudah termasuk domain .my.id atas nama Anda untuk tahun pertama, misalnya namaanda.my.id. Paket Dasar memakai subdomain, dan domain sendiri bisa ditambahkan kapan saja.',
        ],
        [
            'q' => 'Berapa lama pengerjaannya?',
            'a' => 'Paket Dasar 3–5 hari kerja, Profesional 5–7 hari kerja, Premium Dosen sekitar 7 hari kerja, dihitung setelah materi (CV dan foto) lengkap diterima.',
        ],
        [
            'q' => 'Bagaimana cara pembayarannya?',
            'a' => 'DP 50% saat pengerjaan dimulai dan pelunasan saat website siap online. Rincian pembayaran disampaikan saat konsultasi.',
        ],
        [
            'q' => 'Apakah ada biaya tahunan?',
            'a' => 'Ada untuk perpanjangan domain dan hosting mulai tahun kedua, mulai Rp250.000/tahun tergantung domain. Besarnya disampaikan di awal, tanpa biaya tersembunyi.',
        ],
        [
            'q' => 'Apakah saya bisa membuat dan mengedit portofolio sendiri?',
            'a' => 'Bisa. Platform Pakwi Portofolio sudah live dengan versi gratis tanpa kartu kredit: 2 portofolio, 3 kelas, 30 siswa, 18 template, dan semua fitur terbuka (QR/CV, presensi/SPP, materi terkunci, analitik, direktori, AI Bio kunci sendiri, editor tim). Daftar di pakwi.my.id/buat-portofolio, pilih template, alamat pakwi.my.id/p/namaanda langsung aktif, lalu edit sendiri dari HP. Paket jasa di halaman ini untuk Anda yang ingin dibantu pengisian konten dari CV dan memakai domain sendiri.',
        ],
        [
            'q' => 'Bisakah untuk keperluan akreditasi atau kenaikan jabatan?',
            'a' => 'Bisa membantu menampilkan rekam jejak Anda secara rapi — Tridarma, publikasi, dan tautan SINTA/Google Scholar/ORCID. Website ini adalah media presentasi profil; pengisian sistem resmi kampus tetap mengikuti ketentuan institusi Anda.',
        ],
    ],

];
