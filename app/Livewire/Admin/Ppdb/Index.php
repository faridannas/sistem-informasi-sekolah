<?php

namespace App\Livewire\Admin\Ppdb;

use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public function acceptStudent($name, $email)
    {
        // 1. Cek apakah user sudah ada
        $user = \App\Models\User::where('email', $email)->first();
        
        if (!$user) {
            // 2. Buat User baru
            $user = \App\Models\User::create([
                'name' => $name,
                'email' => $email,
                'password' => \Illuminate\Support\Facades\Hash::make('siswa123'), // password default
                'is_active' => true,
            ]);

            // 3. Beri Role Siswa
            $user->assignRole('siswa');

            // 4. Buat data Siswa
            \App\Models\Student::create([
                'user_id' => $user->id,
                'nis' => '2026' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
                'status' => 'active',
            ]);

            session()->flash('success', "Akun untuk $name berhasil dibuat! Password default: siswa123");
        } else {
            session()->flash('error', "Email $email sudah terdaftar di sistem.");
        }
    }

    public function render()
    {
        return view('livewire.admin.ppdb.index')->extends('layouts.app');
    }
}
