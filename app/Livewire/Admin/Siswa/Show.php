<?php

namespace App\Livewire\Admin\Siswa;

use App\Models\Student;
use Livewire\Component;

class Show extends Component
{
    public Student $student;

    public function mount(Student $student)
    {
        $this->student = $student->load(['user', 'class', 'parent']);
    }

    public function render()
    {
        return view('livewire.admin.siswa.show')->extends('layouts.app');
    }
}
