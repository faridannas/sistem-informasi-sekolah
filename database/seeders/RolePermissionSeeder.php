<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ===== DEFINE PERMISSIONS =====
        $permissions = [
            // Dashboard
            'dashboard.view',
            'analytics.view',

            // Akademik - Siswa
            'siswa.view', 'siswa.create', 'siswa.edit', 'siswa.delete',

            // Akademik - Kelas
            'kelas.view', 'kelas.manage',

            // Akademik - Jadwal
            'jadwal.view', 'jadwal.manage',

            // Akademik - Absensi
            'absensi.view', 'absensi.input',

            // Akademik - Nilai
            'nilai.view', 'nilai.input', 'nilai.approve',

            // Akademik - Rapor
            'rapor.view', 'rapor.generate',

            // Ujian / CBT
            'ujian.view', 'ujian.manage', 'ujian.take',

            // Keuangan
            'keuangan.view', 'keuangan.manage',
            'tagihan.view', 'tagihan.create', 'tagihan.edit', 'tagihan.delete',
            'pembayaran.view', 'pembayaran.process',
            'payroll.view', 'payroll.manage',
            'laporan_keuangan.view',

            // PPDB
            'ppdb.view', 'ppdb.manage',

            // HRD
            'hrd.view', 'hrd.manage',
            'pegawai.view', 'pegawai.manage',
            'cuti.view', 'cuti.approve',

            // Asrama
            'asrama.view', 'asrama.manage',

            // Kesehatan
            'kesehatan.view', 'kesehatan.manage',

            // Guru
            'guru.view', 'guru.manage',

            // Portal-spesifik
            'portal.siswa', 'portal.ortu', 'portal.guru',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // ===== DEFINE ROLES & ASSIGN PERMISSIONS =====

        // SUPERADMIN — semua permission
        $superadmin = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);
        $superadmin->syncPermissions(Permission::all());

        // ADMIN — hampir semua, kecuali payroll dan hapus data kritis
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions([
            'dashboard.view', 'analytics.view',
            'siswa.view', 'siswa.create', 'siswa.edit',
            'kelas.view', 'kelas.manage',
            'jadwal.view', 'jadwal.manage',
            'absensi.view', 'absensi.input',
            'nilai.view', 'nilai.approve',
            'rapor.view', 'rapor.generate',
            'ujian.view', 'ujian.manage',
            'keuangan.view', 'tagihan.view', 'tagihan.create', 'tagihan.edit',
            'pembayaran.view', 'pembayaran.process',
            'ppdb.view', 'ppdb.manage',
            'guru.view',
            'asrama.view', 'asrama.manage',
            'kesehatan.view', 'kesehatan.manage',
        ]);

        // GURU — input nilai, absensi, akses kelasnya
        $guru = Role::firstOrCreate(['name' => 'guru', 'guard_name' => 'web']);
        $guru->syncPermissions([
            'jadwal.view',
            'absensi.view', 'absensi.input',
            'nilai.view', 'nilai.input',
            'rapor.view',
            'ujian.view', 'ujian.manage',
            'portal.guru',
        ]);

        // WALI KELAS — guru + lebih banyak akses kelas
        $waliKelas = Role::firstOrCreate(['name' => 'wali_kelas', 'guard_name' => 'web']);
        $waliKelas->syncPermissions([
            'siswa.view',
            'kelas.view',
            'jadwal.view',
            'absensi.view', 'absensi.input',
            'nilai.view', 'nilai.input',
            'rapor.view', 'rapor.generate',
            'ujian.view', 'ujian.manage',
            'portal.guru',
        ]);

        // SISWA — hanya lihat data sendiri
        $siswa = Role::firstOrCreate(['name' => 'siswa', 'guard_name' => 'web']);
        $siswa->syncPermissions([
            'jadwal.view',
            'absensi.view',
            'nilai.view',
            'rapor.view',
            'ujian.view', 'ujian.take',
            'tagihan.view',
            'portal.siswa',
        ]);

        // ORANG TUA — monitoring anak
        $orangTua = Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);
        $orangTua->syncPermissions([
            'absensi.view',
            'nilai.view',
            'rapor.view',
            'tagihan.view',
            'portal.ortu',
        ]);

        // KEUANGAN — akses modul keuangan penuh
        $keuangan = Role::firstOrCreate(['name' => 'keuangan', 'guard_name' => 'web']);
        $keuangan->syncPermissions([
            'dashboard.view',
            'keuangan.view', 'keuangan.manage',
            'tagihan.view', 'tagihan.create', 'tagihan.edit', 'tagihan.delete',
            'pembayaran.view', 'pembayaran.process',
            'payroll.view', 'payroll.manage',
            'laporan_keuangan.view',
            'siswa.view',
        ]);

        // HRD
        $hrd = Role::firstOrCreate(['name' => 'hrd', 'guard_name' => 'web']);
        $hrd->syncPermissions([
            'dashboard.view',
            'hrd.view', 'hrd.manage',
            'pegawai.view', 'pegawai.manage',
            'payroll.view', 'payroll.manage',
            'cuti.view', 'cuti.approve',
        ]);

        // KEPALA SEKOLAH — view semua, manage tidak
        $kepsek = Role::firstOrCreate(['name' => 'kepala_sekolah', 'guard_name' => 'web']);
        $kepsek->syncPermissions([
            'dashboard.view', 'analytics.view',
            'siswa.view', 'kelas.view', 'jadwal.view',
            'absensi.view', 'nilai.view', 'rapor.view',
            'keuangan.view', 'tagihan.view', 'pembayaran.view', 'laporan_keuangan.view',
            'hrd.view', 'pegawai.view',
            'guru.view',
        ]);

        $this->command->info('✅ Roles & Permissions berhasil di-seed!');
    }
}
