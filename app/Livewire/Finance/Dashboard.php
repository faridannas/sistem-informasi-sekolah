<?php

namespace App\Livewire\Finance;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.finance.dashboard')->extends('layouts.app');
    }
}
