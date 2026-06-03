<?php

namespace App\Livewire\Admin\TahunAjaran;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.tahun-ajaran.index')->extends('layouts.app');
    }
}
