<?php

namespace App\Livewire\Siswa;

use Livewire\Component;

class Nilai extends Component
{
    public function render()
    {
        return view('livewire.siswa.nilai')->extends('layouts.app');
    }
}
