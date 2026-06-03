<?php

namespace App\Livewire\Admin\Nilai;

use App\Models\SchoolClass;
use App\Models\Subject;
use Livewire\Component;

class Index extends Component
{
    public $selectedClass = null;
    public $selectedSubject = null;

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
        $subjects = Subject::orderBy('name')->get();
        
        $students = [];
        if ($this->selectedClass) {
            $class = SchoolClass::with('students.user')->find($this->selectedClass);
            if ($class) {
                $students = $class->students;
            }
        }

        return view('livewire.admin.nilai.index', [
            'classes' => $classes,
            'subjects' => $subjects,
            'students' => $students
        ])->extends('layouts.app');
    }
}
