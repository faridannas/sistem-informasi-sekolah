<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Tahun Ajaran Aktif
        $academicYear = AcademicYear::firstOrCreate(
            ['name' => '2025/2026', 'semester' => 'ganjil'],
            [
                'start_date' => '2025-07-14',
                'end_date'   => '2025-12-20',
                'is_active'  => true,
            ]
        );

        // Superadmin
        $superadmin = User::updateOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name'      => 'Super Admin',
                'password'  => Hash::make('password'),
                'phone'     => '08100000001',
                'is_active' => true,
            ]
        );
        $superadmin->assignRole('superadmin');

        // Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'      => 'Admin Sekolah',
                'password'  => Hash::make('password'),
                'phone'     => '08100000002',
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        // Demo Guru
        $guru = User::updateOrCreate(
            ['email' => 'guru@gmail.com'],
            [
                'name'      => 'Budi Santoso, S.Pd',
                'password'  => Hash::make('password'),
                'phone'     => '08100000003',
                'is_active' => true,
            ]
        );
        $guru->assignRole('guru');

        // Demo Siswa
        $siswa = User::updateOrCreate(
            ['email' => 'siswa@gmail.com'],
            [
                'name'      => 'Ahmad Fauzi',
                'password'  => Hash::make('password'),
                'phone'     => '08100000004',
                'is_active' => true,
            ]
        );
        $siswa->assignRole('siswa');

        // Demo Orang Tua
        $ortu = User::updateOrCreate(
            ['email' => 'ortu@gmail.com'],
            [
                'name'      => 'Bapa Fauzan',
                'password'  => Hash::make('password'),
                'phone'     => '08100000005',
                'is_active' => true,
            ]
        );
        $ortu->assignRole('orang_tua');

        // Demo Keuangan
        $keuangan = User::updateOrCreate(
            ['email' => 'keuangan@gmail.com'],
            [
                'name'      => 'Sri Wahyuni',
                'password'  => Hash::make('password'),
                'phone'     => '08100000006',
                'is_active' => true,
            ]
        );
        $keuangan->assignRole('keuangan');

        $this->command->info('✅ Demo users berhasil dibuat!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Superadmin', 'superadmin@gmail.com', 'password'],
                ['Admin', 'admin@gmail.com', 'password'],
                ['Guru', 'guru@gmail.com', 'password'],
                ['Siswa', 'siswa@gmail.com', 'password'],
                ['Orang Tua', 'ortu@gmail.com', 'password'],
                ['Keuangan', 'keuangan@gmail.com', 'password'],
            ]
        );
    }
}
