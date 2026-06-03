<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\User;
use App\Models\AcademicYear;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil Tahun Ajaran Aktif
        $academicYear = AcademicYear::where('is_active', true)->first();

        if (!$academicYear) {
            $academicYear = AcademicYear::create([
                'name' => '2025/2026',
                'semester' => 'ganjil',
                'start_date' => '2025-07-14',
                'end_date' => '2025-12-20',
                'is_active' => true,
            ]);
        }

        // 1. Mata Pelajaran
        $subjects = [
            ['name' => 'Matematika', 'code' => 'MTK', 'is_active' => true],
            ['name' => 'Bahasa Indonesia', 'code' => 'BIN', 'is_active' => true],
            ['name' => 'Bahasa Inggris', 'code' => 'BIG', 'is_active' => true],
            ['name' => 'Fisika', 'code' => 'FIS', 'is_active' => true],
            ['name' => 'Biologi', 'code' => 'BIO', 'is_active' => true],
            ['name' => 'Sejarah', 'code' => 'SEJ', 'is_active' => true],
            ['name' => 'Pendidikan Agama', 'code' => 'PAI', 'is_active' => true],
        ];

        foreach ($subjects as $sub) {
            Subject::updateOrCreate(['code' => $sub['code']], $sub);
        }

        // 2. Kelas
        $classes = [
            ['level' => 'X', 'name' => 'A'],
            ['level' => 'X', 'name' => 'B'],
            ['level' => 'XI', 'name' => 'IPA 1'],
            ['level' => 'XI', 'name' => 'IPS 1'],
            ['level' => 'XII', 'name' => 'IPA 1'],
        ];

        foreach ($classes as $cls) {
            SchoolClass::updateOrCreate(
                ['level' => $cls['level'], 'name' => $cls['name'], 'academic_year_id' => $academicYear->id],
                array_merge($cls, ['academic_year_id' => $academicYear->id])
            );
        }

        // 3. Data Guru
        $guruUser = User::role('guru')->first();
        if ($guruUser) {
            Teacher::updateOrCreate(
                ['user_id' => $guruUser->id],
                [
                    'nip' => '198501012010011001',
                    'full_name' => $guruUser->name,
                    'gender' => 'L',
                    'specialization' => 'Matematika',
                    'status' => 'aktif'
                ]
            );
        }

        // 4. Data Siswa
        $siswaUser = User::role('siswa')->first();
        $classX = SchoolClass::where('level', 'X')->first();
        
        if ($siswaUser && $classX) {
            Student::updateOrCreate(
                ['user_id' => $siswaUser->id],
                [
                    'class_id' => $classX->id,
                    'academic_year_id' => $academicYear->id,
                    'nis' => '2026001',
                    'full_name' => $siswaUser->name,
                    'gender' => 'L',
                    'status' => 'aktif'
                ]
            );
        }
    }
}
