<?php

namespace App\Livewire\Admin\Pegawai;

use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public function render()
    {
        return view('livewire.admin.pegawai.index')->extends('layouts.app');
    }
}
