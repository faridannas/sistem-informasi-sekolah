<?php

namespace App\Livewire\Admin\Mapel;

use App\Models\Subject;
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
    public $subject_id;
    
    // Form Properties
    public $code = '';
    public $name = '';
    public $type = 'Umum'; // Umum, Kejuruan, Muatan Lokal
    public $kkm = 75;

    protected function rules()
    {
        $codeRule = $this->isEditMode 
            ? 'required|string|max:20|unique:subjects,code,' . $this->subject_id 
            : 'required|string|max:20|unique:subjects,code';

        return [
            'code' => $codeRule,
            'name' => 'required|string|max:100',
            'type' => 'required|in:Umum,Kejuruan,Muatan Lokal,Peminatan',
            'kkm' => 'required|integer|min:0|max:100',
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
        $this->reset(['subject_id', 'code', 'name', 'type', 'kkm', 'isEditMode']);
        $this->resetErrorBag();
    }

    public function editSubject($id)
    {
        $this->resetForm();
        
        $subject = Subject::findOrFail($id);
        $this->subject_id = $subject->id;
        $this->code = $subject->code;
        $this->name = $subject->name;
        $this->type = $subject->type;
        $this->kkm = $subject->kkm;
        
        $this->isEditMode = true;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->isEditMode) {
            $subject = Subject::findOrFail($this->subject_id);
            
            $subject->update([
                'code' => $this->code,
                'name' => $this->name,
                'type' => $this->type,
                'kkm' => $this->kkm,
            ]);

            session()->flash('message', 'Mata Pelajaran berhasil diperbarui.');
        } else {
            Subject::create([
                'code' => $this->code,
                'name' => $this->name,
                'type' => $this->type,
                'kkm' => $this->kkm,
            ]);

            session()->flash('message', 'Mata Pelajaran baru ditambahkan.');
        }

        $this->closeModal();
    }

    public function deleteSubject($id)
    {
        Subject::findOrFail($id)->delete();
        session()->flash('message', 'Mata Pelajaran berhasil dihapus.');
    }

    public function render()
    {
        $subjects = Subject::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('code', 'like', '%' . $this->search . '%');
            })
            ->orderBy('type')
            ->orderBy('name')
            ->paginate($this->perPage);

        return view('livewire.admin.mapel.index', compact('subjects'))->extends('layouts.app');
    }
}
