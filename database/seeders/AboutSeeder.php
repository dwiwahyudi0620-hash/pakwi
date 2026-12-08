<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\Skill;
use App\Models\TimelineItem;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    public function run(): void
    {
        $timeline = [
            ['year' => '2000', 'title' => 'Junior Programmer', 'description' => 'P3GI Pasuruan — Sistem Informasi Keuangan (Teknik Informatika - ITS).', 'sort_order' => 1],
            ['year' => '2001', 'title' => 'Network Engineer', 'description' => 'Kabupaten Malang — manajemen jaringan komputer.', 'sort_order' => 2],
            ['year' => '2008', 'title' => 'Guru SMAN 2 Kota Mojokerto', 'description' => 'Guru TIK, Informatika, dan Koding & Kecerdasan Artifisial (KKA).', 'sort_order' => 3],
            ['year' => '2017', 'title' => 'Ketua MGMP TIK/Informatika', 'description' => 'Ketua MGMP Informatika/TIK Kota Mojokerto hingga sekarang.', 'sort_order' => 4],
            ['year' => '2019', 'title' => 'Sertifikasi Pendidik', 'description' => 'Memperoleh Sertifikat Pendidik (Serdik).', 'sort_order' => 5],
            ['year' => '2020', 'title' => 'SICUPANG', 'description' => 'Project Manager & Sistem Analis — Aplikasi Perpustakaan Kota Mojokerto.', 'sort_order' => 6],
            ['year' => '2021', 'title' => 'PUNGGAWA', 'description' => 'Project Manager & Sistem Analis — Aplikasi Satpol PP Kota Mojokerto.', 'sort_order' => 7],
            ['year' => '2022', 'title' => 'CS50 Harvard & PPPK', 'description' => 'CS50 Harvard University (Beasiswa LPDP Microcredential); PPPK Angkatan 1.', 'sort_order' => 8],
            ['year' => '2023', 'title' => 'Guru Penggerak Angkatan 9', 'description' => 'Lulus Program Guru Penggerak Angkatan 9.', 'sort_order' => 9],
            ['year' => '2024', 'title' => 'Co-Kapten Belajar.id', 'description' => 'Co-Kapten Belajar.id Mojokerto.', 'sort_order' => 10],
            ['year' => '2025', 'title' => 'Ketua DPW AGTIKNAS & SIMPELDIGI', 'description' => 'Ketua DPW AGTIKNAS Jawa Timur; Project Manager SIMPELDIGI.', 'sort_order' => 11],
            ['year' => '2026', 'title' => 'Wisudawan Terbaik S2 UM', 'description' => 'Lulus S2 Pendidikan Bisnis FEB Universitas Negeri Malang sebagai Wisudawan Terbaik (IPK 4,00).', 'sort_order' => 12],
        ];
        foreach ($timeline as $row) {
            TimelineItem::updateOrCreate(['year' => $row['year'], 'title' => $row['title']], $row);
        }

        $skills = [
            ['name' => 'Network Administrator', 'category' => 'Jaringan', 'level' => 0, 'sort_order' => 1],
            ['name' => 'Web Development (Frontend & Backend)', 'category' => 'Pengembangan', 'level' => 0, 'sort_order' => 2],
            ['name' => 'Web Design', 'category' => 'Pengembangan', 'level' => 0, 'sort_order' => 3],
            ['name' => 'Administrasi Server Debian/Linux', 'category' => 'Server', 'level' => 0, 'sort_order' => 4],
            ['name' => 'Sistem Operasi Windows & Linux', 'category' => 'Server', 'level' => 0, 'sort_order' => 5],
            ['name' => 'Virtualisasi (VirtualBox, Proxmox)', 'category' => 'Server', 'level' => 0, 'sort_order' => 6],
            ['name' => 'Manajemen Remote Access Server', 'category' => 'Jaringan', 'level' => 0, 'sort_order' => 7],
            ['name' => 'Manajemen Jaringan Komputer', 'category' => 'Jaringan', 'level' => 0, 'sort_order' => 8],
        ];
        foreach ($skills as $row) {
            Skill::updateOrCreate(['name' => $row['name']], $row);
        }

        $certs = [
            ['name' => 'Sertifikasi Pendidik (Serdik)', 'issuer' => 'Kemendikbudristek', 'year' => '2019', 'sort_order' => 1],
            ['name' => 'MTCNA — MikroTik Certified Network Associate', 'issuer' => 'MikroTik', 'year' => null, 'sort_order' => 2],
            ['name' => 'MTCRE — MikroTik Certified Routing Engineer', 'issuer' => 'MikroTik', 'year' => null, 'sort_order' => 3],
            ['name' => 'CS50 Harvard University', 'issuer' => 'Beasiswa LPDP Microcredential', 'year' => '2022', 'sort_order' => 4],
            ['name' => 'Guru Penggerak Angkatan 9', 'issuer' => 'Kemendikbudristek', 'year' => '2023', 'sort_order' => 5],
        ];
        foreach ($certs as $row) {
            Certification::updateOrCreate(['name' => $row['name']], $row);
        }
    }
}
