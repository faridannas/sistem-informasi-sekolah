<?php

namespace App\Livewire\Siswa;

use Livewire\Component;

class Rapor extends Component
{
    public function render()
    {
        return view('livewire.siswa.rapor')->extends('layouts.app');
    }
}
