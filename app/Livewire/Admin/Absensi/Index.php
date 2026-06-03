<?php

namespace App\Livewire\Admin\Absensi;

use App\Models\SchoolClass;
use Livewire\Component;

class Index extends Component
{
    public $selectedClass = null;
    public $selectedDate = '';

    public function mount()
    {
        $this->selectedDate = date('Y-m-d');
        $firstClass = SchoolClass::orderBy('level')->orderBy('name')->first();
        if ($firstClass) {
            $this->selectedClass = $firstClass->id;
        }
    }

    public function render()
    {
        $classes = SchoolClass::orderBy('level')->orderBy('name')->get();
        
        // Load students for selected class if any
        $students = [];
        if ($this->selectedClass) {
            $class = SchoolClass::with('students.user')->find($this->selectedClass);
            if ($class) {
                $students = $class->students;
            }
        }

        return view('livewire.admin.absensi.index', [
            'classes' => $classes,
            'students' => $students
        ])->extends('layouts.app');
    }
}
