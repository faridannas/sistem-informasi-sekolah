<?php

namespace App\Livewire\Admin\Keuangan;

use Livewire\Component;

class Laporan extends Component
{
    public function render()
    {
        return view('livewire.admin.keuangan.laporan')->extends('layouts.app');
    }
}
