<?php

namespace App\Livewire\Admin\Guru;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    
    // Properties Modal
    public $isModalOpen = false;
    public $isEditMode = false;
    public $teacher_id;
    
    // Form Properties
    public $name = '';
    public $email = '';
    public $nip = '';
    public $gender = 'L';
    public $phone = '';
    public $address = '';
    public $status = 'Aktif';

    protected function rules()
    {
        $emailRule = $this->isEditMode 
            ? 'required|email|unique:users,email,' . Teacher::find($this->teacher_id)->user_id 
            : 'required|email|unique:users,email';
            
        $nipRule = $this->isEditMode 
            ? 'required|string|max:20|unique:teachers,nip,' . $this->teacher_id 
            : 'required|string|max:20|unique:teachers,nip';

        return [
            'name' => 'required|string|max:255',
            'email' => $emailRule,
            'nip' => $nipRule,
            'gender' => 'required|in:L,P',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string',
            'status' => 'required|in:Aktif,Cuti,Pindah,Pensiun',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->resetForm();
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['teacher_id', 'name', 'email', 'nip', 'gender', 'phone', 'address', 'status', 'isEditMode']);
        $this->resetErrorBag();
    }

    public function editTeacher($id)
    {
        $this->resetForm();
        
        $teacher = Teacher::with('user')->findOrFail($id);
        $this->teacher_id = $teacher->id;
        $this->name = $teacher->user->name;
        $this->email = $teacher->user->email;
        $this->nip = $teacher->nip;
        $this->gender = $teacher->gender;
        $this->phone = $teacher->phone;
        $this->address = $teacher->address;
        $this->status = $teacher->status;
        
        $this->isEditMode = true;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->isEditMode) {
            $teacher = Teacher::findOrFail($this->teacher_id);
            
            // Update User
            $teacher->user->update([
                'name' => $this->name,
                'email' => $this->email,
            ]);

            // Update Teacher Data
            $teacher->update([
                'nip' => $this->nip,
                'gender' => $this->gender,
                'phone' => $this->phone,
                'address' => $this->address,
                'status' => $this->status,
            ]);

            session()->flash('message', 'Data Guru berhasil diperbarui.');
        } else {
            // 1. Create User (Guru)
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->nip), // Password default NIP
                'is_active' => true,
            ]);

            $user->assignRole('guru');

            // 2. Create Teacher Profile
            Teacher::create([
                'user_id' => $user->id,
                'nip' => $this->nip,
                'gender' => $this->gender,
                'phone' => $this->phone,
                'address' => $this->address,
                'status' => $this->status,
            ]);

            session()->flash('message', 'Guru baru ditambahkan. Akun terbuat otomatis (Password: ' . $this->nip . ').');
        }

        $this->closeModal();
    }

    public function render()
    {
        $teachers = Teacher::query()
            ->with('user')
            ->when($this->search, function ($query) {
                $query->where('nip', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function($q) {
                          $q->where('name', 'like', '%' . $this->search . '%');
                      });
            })
            ->paginate($this->perPage);

        return view('livewire.admin.guru.index', compact('teachers'))->extends('layouts.app');
    }
}
