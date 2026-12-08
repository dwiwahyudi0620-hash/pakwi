<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat akun admin pemilik.
 * Kata sandi dibaca dari env ADMIN_SEED_PASSWORD (jangan ditulis di berkas).
 * Contoh: ADMIN_SEED_PASSWORD='....' php artisan db:seed --class=AdminUserSeeder
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = (string) env('ADMIN_SEED_PASSWORD', '');

        if ($password === '') {
            $this->command->error('ADMIN_SEED_PASSWORD kosong — akun admin TIDAK dibuat. Jalankan seeder dengan env tersebut.');
            return;
        }

        User::updateOrCreate(
            ['email' => 'dwiwahyudi0620@gmail.com'],
            [
                'name' => 'Dwi Wahyudi',
                'password' => Hash::make($password),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Akun admin dwiwahyudi0620@gmail.com siap. Segera ganti kata sandi sementara lewat menu Profil.');
    }
}
