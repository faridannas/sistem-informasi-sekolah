<?php

namespace App\Livewire\Admin\Asrama;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.asrama.index')->extends('layouts.app');
    }
}
