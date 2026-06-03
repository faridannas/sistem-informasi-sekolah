<?php

namespace App\Livewire\Admin;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use Livewire\Component;

class Dashboard extends Component
{
    public AcademicYear $academicYear;

    public int $totalSiswa       = 0;
    public int $totalGuru        = 0;
    public int $totalKelas       = 0;
    public int $totalPegawai     = 0;
    public float $totalPendapatan = 0;
    public float $totalTagihan   = 0;
    public int $absenHariIni     = 0;
    public int $siswaHadir       = 0;

    public function mount(): void
    {
        $this->academicYear = AcademicYear::where('is_active', true)->firstOrFail();
        $this->loadStats();
    }

    public function loadStats(): void
    {
        $this->totalSiswa    = Student::where('academic_year_id', $this->academicYear->id)->where('status', 'aktif')->count();
        $this->totalGuru     = Teacher::where('status', 'aktif')->count();
        $this->totalKelas    = SchoolClass::where('academic_year_id', $this->academicYear->id)->count();
        $this->totalPegawai  = Employee::where('status', 'aktif')->count();

        $this->totalPendapatan = Invoice::where('academic_year_id', $this->academicYear->id)
            ->where('status', 'lunas')
            ->sum('amount');

        $this->totalTagihan = Invoice::where('academic_year_id', $this->academicYear->id)
            ->where('status', '!=', 'lunas')
            ->sum('amount');

        $today = now()->toDateString();
        $this->absenHariIni = Attendance::whereDate('date', $today)->count();
        $this->siswaHadir   = Attendance::whereDate('date', $today)->where('status', 'hadir')->count();
    }

    public function render()
    {
        return view('livewire.admin.dashboard')
            ->layout('layouts.app', ['title' => 'Dashboard']);
    }
}
