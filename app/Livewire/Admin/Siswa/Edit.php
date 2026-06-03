<?php

namespace App\Livewire\Admin\Siswa;

use App\Models\Student;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Edit extends Component
{
    public Student $student;
    
    // Form variables
    public $name = '';
    public $email = '';
    public $nis = '';
    public $nisn = '';
    public $gender = 'L';
    public $birth_place = '';
    public $birth_date = '';
    public $address = '';
    public $status = 'Aktif';

    public function mount(Student $student)
    {
        $this->student = $student;
        
        // Load data to properties
        $this->name = $student->user->name;
        $this->email = $student->user->email;
        $this->nis = $student->nis;
        $this->nisn = $student->nisn;
        $this->gender = $student->gender;
        $this->birth_place = $student->birth_place;
        $this->birth_date = $student->birth_date;
        $this->address = $student->address;
        $this->status = $student->status;
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->student->user_id)],
            'nis' => ['required', 'string', 'max:20', Rule::unique('students', 'nis')->ignore($this->student->id)],
            'nisn' => ['nullable', 'string', 'max:20', Rule::unique('students', 'nisn')->ignore($this->student->id)],
            'gender' => 'required|in:L,P',
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'status' => 'required|in:Aktif,Lulus,Pindah,Dikeluarkan',
        ];
    }

    protected $messages = [
        'name.required' => 'Nama lengkap wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.unique' => 'Email ini sudah terpakai oleh pengguna lain.',
        'nis.required' => 'NIS wajib diisi.',
        'nis.unique' => 'NIS ini sudah terdaftar pada siswa lain.',
    ];

    public function update()
    {
        $this->validate();

        // 1. Update Akun User
        $this->student->user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        // 2. Update Data Siswa
        $this->student->update([
            'nis' => $this->nis,
            'nisn' => $this->nisn,
            'gender' => $this->gender,
            'birth_place' => $this->birth_place,
            'birth_date' => $this->birth_date,
            'address' => $this->address,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Perubahan data siswa berhasil disimpan.');
        
        return redirect()->route('admin.siswa.index');
    }

    public function render()
    {
        return view('livewire.admin.siswa.edit')->extends('layouts.app');
    }
}
