<?php

namespace App\Livewire\Admin\Keuangan;

use App\Models\SchoolClass;
use Livewire\Component;

class Pembayaran extends Component
{
    public $search = '';

    public function render()
    {
        return view('livewire.admin.keuangan.pembayaran')->extends('layouts.app');
    }
}
