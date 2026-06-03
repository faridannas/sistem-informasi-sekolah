<?php

namespace App\Livewire\Admin\Kesehatan;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.kesehatan.index')->extends('layouts.app');
    }
}
