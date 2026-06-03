<?php

namespace App\Livewire\Admin\Keuangan;

use App\Models\SchoolClass;
use Livewire\Component;

class Tagihan extends Component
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
        $students = [];
        if ($this->selectedClass) {
            $class = SchoolClass::with('students.user')->find($this->selectedClass);
            if ($class) {
                $students = $class->students;
            }
        }

        return view('livewire.admin.keuangan.tagihan', [
            'classes' => $classes,
            'students' => $students
        ])->extends('layouts.app');
    }
}
