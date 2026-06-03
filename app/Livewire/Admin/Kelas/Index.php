<?php

namespace App\Livewire\Admin\Kelas;

use App\Models\SchoolClass; // Modelnya bernama SchoolClass
use App\Models\Teacher;
use App\Models\AcademicYear;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    
    // Properties for Create/Edit Modal
    public $isModalOpen = false;
    public $isEditMode = false;
    public $class_id;
    public $name = '';
    public $level = '';
    public $homeroom_teacher_id = '';
    public $capacity = 30;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:50',
            'level' => 'required|string|max:20',
            'homeroom_teacher_id' => 'nullable|exists:teachers,id',
            'capacity' => 'required|integer|min:1|max:50',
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
        $this->reset(['class_id', 'name', 'level', 'homeroom_teacher_id', 'capacity', 'isEditMode']);
        $this->resetErrorBag();
    }

    public function editClass($id)
    {
        $this->resetForm();
        
        $class = SchoolClass::findOrFail($id);
        $this->class_id = $class->id;
        $this->name = $class->name;
        $this->level = $class->level;
        $this->homeroom_teacher_id = $class->homeroom_teacher_id;
        $this->capacity = $class->capacity;
        
        $this->isEditMode = true;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        $activeYear = AcademicYear::where('is_active', true)->first();

        if ($this->isEditMode) {
            $class = SchoolClass::findOrFail($this->class_id);
            $class->update([
                'name' => $this->name,
                'level' => $this->level,
                'homeroom_teacher_id' => $this->homeroom_teacher_id ?: null,
                'capacity' => $this->capacity,
            ]);
            session()->flash('message', 'Data Kelas berhasil diperbarui.');
        } else {
            SchoolClass::create([
                'name' => $this->name,
                'level' => $this->level,
                'homeroom_teacher_id' => $this->homeroom_teacher_id ?: null,
                'capacity' => $this->capacity,
                'academic_year_id' => $activeYear ? $activeYear->id : 1,
            ]);
            session()->flash('message', 'Data Kelas baru berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function deleteClass($id)
    {
        $class = SchoolClass::findOrFail($id);
        
        // Cek apakah ada siswa di kelas ini
        if ($class->students()->count() > 0) {
            session()->flash('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa terdaftar.');
            return;
        }
        
        $class->delete();
        session()->flash('message', 'Data Kelas berhasil dihapus.');
    }

    public function render()
    {
        $classes = SchoolClass::query()
            ->with(['homeroomTeacher.user', 'students'])
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('level', 'like', '%' . $this->search . '%');
            })
            ->orderBy('level')
            ->orderBy('name')
            ->paginate($this->perPage);

        return view('livewire.admin.kelas.index', [
            'classes' => $classes,
            'teachers' => Teacher::with('user')->where('status', 'Aktif')->get()
        ])->extends('layouts.app');
    }
}
