<?php

namespace App\Livewire\Admin\Rapor;

use App\Models\SchoolClass;
use App\Models\AcademicYear;
use Livewire\Component;

class Index extends Component
{
    public $selectedClass = null;

    public function mount()
    {
        $firstClass = SchoolClass::orderBy('level')->orderBy('name')->first();
        if ($firstClass) {
            $this->selectedClass = $firstClass->id;
        }
    }

    public function render()
    {
        $classes = SchoolClass::orderBy('level')->orderBy('name')->get();
        $activeYear = AcademicYear::where('is_active', true)->first();
        
        $students = [];
        if ($this->selectedClass) {
            $class = SchoolClass::with('students.user')->find($this->selectedClass);
            if ($class) {
                $students = $class->students;
            }
        }

        return view('livewire.admin.rapor.index', [
            'classes' => $classes,
            'students' => $students,
            'activeYear' => $activeYear
        ])->extends('layouts.app');
    }
}
