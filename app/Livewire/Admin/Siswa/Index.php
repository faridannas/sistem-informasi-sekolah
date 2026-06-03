<?php

namespace App\Livewire\Admin\Siswa;

use App\Models\Student;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $status = '';

    // Reset pagination ketika melakukan pencarian
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function deleteStudent($id)
    {
        $student = Student::findOrFail($id);
        
        // Hapus akun user terkait jika ada
        if ($student->user_id) {
            $student->user->delete();
        }
        
        $student->delete();
        
        session()->flash('message', 'Data siswa berhasil dihapus.');
    }

    public function render()
    {
        $query = Student::query()
            ->with(['user', 'class', 'parent'])
            ->when($this->search, function ($query) {
                $query->where('nis', 'like', '%' . $this->search . '%')
                      ->orWhere('nisn', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function ($q) {
                          $q->where('name', 'like', '%' . $this->search . '%');
                      });
            })
            ->when($this->status !== '', function ($query) {
                $query->where('status', $this->status);
            })
            ->orderBy('created_at', 'desc');

        return view('livewire.admin.siswa.index', [
            'students' => $query->paginate($this->perPage)
        ])->extends('layouts.app'); // Gunakan layout app.blade.php
    }
}
