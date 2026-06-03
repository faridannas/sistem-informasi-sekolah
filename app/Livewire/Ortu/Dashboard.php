<?php

namespace App\Livewire\Ortu;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.ortu.dashboard')->extends('layouts.app');
    }
}
