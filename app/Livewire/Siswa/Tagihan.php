<?php

namespace App\Livewire\Siswa;

use Livewire\Component;

class Tagihan extends Component
{
    public function render()
    {
        return view('livewire.siswa.tagihan')->extends('layouts.app');
    }
}
