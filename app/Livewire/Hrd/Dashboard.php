<?php

namespace App\Livewire\Hrd;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.hrd.dashboard')->extends('layouts.app');
    }
}
