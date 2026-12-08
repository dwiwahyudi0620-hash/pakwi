<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Identitas situs
            ['key' => 'site_name', 'value' => 'Pak Wi', 'group' => 'site'],
            ['key' => 'site_title', 'value' => 'Dwi Wahyudi — Guru Informatika & Pengembang Teknologi Pendidikan', 'group' => 'site'],
            ['key' => 'tagline', 'value' => 'Guru yang mengajar, engineer yang membangun.', 'group' => 'site'],
            ['key' => 'hero_title', 'value' => 'Dwi Wahyudi, S.Kom., M.Pd.', 'group' => 'site'],
            ['key' => 'hero_subtitle', 'value' => 'Guru Informatika • Pengembang Teknologi Pendidikan', 'group' => 'site'],
            ['key' => 'hero_text', 'value' => 'Guru Informatika dan Koding & Kecerdasan Artifisial (KKA) di SMAN 2 Kota Mojokerto sejak 2008 — merancang sistem nyata yang dipakai sekolah, dan membangun media belajar untuk siswa.', 'group' => 'site'],
            ['key' => 'profile_photo_url', 'value' => 'http://elearning.sman2mojokerto.sch.id:2403/assets/img/photos/dwiw.png', 'group' => 'site'],
            ['key' => 'location', 'value' => 'SMAN 2 Kota Mojokerto, Jawa Timur', 'group' => 'site'],

            // Bio (dari CV)
            ['key' => 'about_bio', 'value' => "Sebagai Guru Informatika dan praktisi teknologi yang aktif di komunitas digital, dengan minat kuat pada pemrograman dan jaringan komputer. Menguasai beberapa bahasa pemrograman, berbagai sistem operasi, serta memiliki pemahaman yang baik dalam manajemen jaringan komputer. Analitis, detail, dan berorientasi pada pengembangan inovasi teknologi dalam pendidikan.\n\nSelain mengajar, saya merancang dan mengelola sistem nyata yang dipakai sekolah: e-learning Moodle, CBT dan Exam Browser, ExAdmind untuk monitoring ujian, serta SIMPEL-Digi untuk monitoring pembelajaran. Di luar sekolah, saya memimpin komunitas guru — MGMP Informatika/TIK Kota Mojokerto dan DPW AGTIKNAS Jawa Timur — dan terlibat dalam proyek aplikasi untuk pemerintah kota.", 'group' => 'about'],
            ['key' => 'about_roles', 'value' => "Ketua MGMP Informatika/TIK Kota Mojokerto|Ketua DPW AGTIKNAS Jawa Timur|Co-Kapten Belajar.id Mojokerto|Koordinator IT SMAN 2 Kota Mojokerto", 'group' => 'about'],

            // Kontak & sosial — hanya yang sudah pasti; sisanya kosong untuk diisi pemilik
            ['key' => 'email', 'value' => '', 'group' => 'contact'],
            ['key' => 'whatsapp', 'value' => '', 'group' => 'contact'],
            ['key' => 'instagram', 'value' => '', 'group' => 'social'],
            ['key' => 'facebook', 'value' => '', 'group' => 'social'],
            ['key' => 'youtube', 'value' => '', 'group' => 'social'],
            ['key' => 'tiktok', 'value' => '', 'group' => 'social'],
            ['key' => 'x', 'value' => '', 'group' => 'social'],
            ['key' => 'linkedin', 'value' => '', 'group' => 'social'],
            ['key' => 'github', 'value' => 'https://github.com/dwiwahyudi0620-hash', 'group' => 'social'],
            ['key' => 'cv_url', 'value' => 'http://elearning.sman2mojokerto.sch.id:2403/about', 'group' => 'site'],

            // Statistik (dapat diubah dari dashboard)
            ['key' => 'stat_teaching_years', 'value' => '18', 'group' => 'stats'],
            ['key' => 'stat_teaching_label', 'value' => 'Tahun Mengajar', 'group' => 'stats'],
            ['key' => 'stat_apps', 'value' => '12', 'group' => 'stats'],
            ['key' => 'stat_apps_label', 'value' => 'Aplikasi Dibangun', 'group' => 'stats'],
            ['key' => 'stat_students', 'value' => '1.273', 'group' => 'stats'],
            ['key' => 'stat_students_label', 'value' => 'Siswa Gladi ASAS 2026', 'group' => 'stats'],
            ['key' => 'stat_roles', 'value' => '3', 'group' => 'stats'],
            ['key' => 'stat_roles_label', 'value' => 'Komunitas Dipimpin', 'group' => 'stats'],

            // AI
            ['key' => 'ai_provider', 'value' => 'gemini', 'group' => 'ai'],
            ['key' => 'ai_model', 'value' => 'gemini-2.5-flash', 'group' => 'ai'],
            ['key' => 'ai_style', 'value' => 'formal', 'group' => 'ai'],
            ['key' => 'ai_length', 'value' => 'sedang', 'group' => 'ai'],

            // Media sosial: auto-post (mati sampai kredensial dipasang)
            ['key' => 'auto_post_instagram', 'value' => '0', 'group' => 'social'],
            ['key' => 'auto_post_facebook', 'value' => '0', 'group' => 'social'],
            ['key' => 'auto_post_whatsapp', 'value' => '0', 'group' => 'social'],
            ['key' => 'auto_post_x', 'value' => '0', 'group' => 'social'],

            // SEO
            ['key' => 'seo_description', 'value' => 'Portofolio Dwi Wahyudi (Pak Wi) — Guru Informatika SMAN 2 Kota Mojokerto, pengembang teknologi pendidikan: aplikasi belajar, sistem ujian, dan media belajar interaktif.', 'group' => 'seo'],
        ];

        foreach ($data as $row) {
            Setting::updateOrCreate(['key' => $row['key']], $row);
        }
    }
}
