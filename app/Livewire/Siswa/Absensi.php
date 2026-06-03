<?php

namespace App\Livewire\Siswa;

use Livewire\Component;

class Absensi extends Component
{
    public function render()
    {
        return view('livewire.siswa.absensi')->extends('layouts.app');
    }
}
