<?php

namespace App\Livewire\Admin\Siswa;

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Create extends Component
{
    // Form variables
    public $name = '';
    public $email = '';
    public $nis = '';
    public $nisn = '';
    public $gender = 'L';
    public $birth_place = '';
    public $birth_date = '';
    public $address = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'nis' => 'required|string|unique:students,nis|max:20',
        'nisn' => 'nullable|string|unique:students,nisn|max:20',
        'gender' => 'required|in:L,P',
        'birth_place' => 'nullable|string|max:100',
        'birth_date' => 'nullable|date',
        'address' => 'nullable|string',
    ];

    protected $messages = [
        'name.required' => 'Nama siswa harus diisi.',
        'email.required' => 'Email harus diisi untuk akun login siswa.',
        'email.unique' => 'Email ini sudah digunakan.',
        'nis.required' => 'NIS (Nomor Induk Siswa) wajib diisi.',
        'nis.unique' => 'NIS ini sudah terdaftar di sistem.',
    ];

    public function save()
    {
        $this->validate();

        // 1. Buat Akun User untuk Siswa
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->nis), // Default password = NIS
            'is_active' => true,
        ]);

        // Assign role siswa via Spatie
        $user->assignRole('siswa');

        // 2. Buat Data Siswanya
        Student::create([
            'user_id' => $user->id,
            'nis' => $this->nis,
            'nisn' => $this->nisn,
            'gender' => $this->gender,
            'birth_place' => $this->birth_place,
            'birth_date' => $this->birth_date,
            'address' => $this->address,
            'status' => 'Aktif',
            'academic_year_id' => 1, // Default ke tahun ajaran aktif (di real app: ambil dari setting)
        ]);

        session()->flash('message', 'Data siswa berhasil ditambahkan. Akun siswa otomatis dibuat dengan password: ' . $this->nis);
        
        return redirect()->route('admin.siswa.index');
    }

    public function render()
    {
        return view('livewire.admin.siswa.create')->extends('layouts.app');
    }
}
