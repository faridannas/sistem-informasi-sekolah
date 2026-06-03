<?php

namespace App\Livewire\Admin\Jadwal;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Schedule;
use App\Models\ClassSubject;
use App\Models\AcademicYear;
use Livewire\Component;

class Index extends Component
{
    public $selectedClass = null;
    
    // Properties for modal
    public $isModalOpen = false;
    public $isEditMode = false;
    public $schedule_id;
    
    public $subject_id = '';
    public $teacher_id = '';
    public $day = 'Senin';
    public $start_time = '';
    public $end_time = '';
    public $room = '';

    protected $rules = [
        'subject_id' => 'required|exists:subjects,id',
        'teacher_id' => 'required|exists:teachers,id',
        'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
        'start_time' => 'required',
        'end_time' => 'required|after:start_time',
        'room' => 'nullable|string|max:50',
    ];

    public function mount()
    {
        $firstClass = SchoolClass::orderBy('level')->orderBy('name')->first();
        if ($firstClass) {
            $this->selectedClass = $firstClass->id;
        }
    }

    public function openModal()
    {
        if (!$this->selectedClass) {
            session()->flash('error', 'Pilih kelas terlebih dahulu.');
            return;
        }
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
        $this->reset(['schedule_id', 'subject_id', 'teacher_id', 'day', 'start_time', 'end_time', 'room', 'isEditMode']);
        $this->resetErrorBag();
        $this->day = 'Senin';
    }

    public function editSchedule($id)
    {
        $this->resetForm();
        
        $schedule = Schedule::with('classSubject')->findOrFail($id);
        
        $this->schedule_id = $schedule->id;
        $this->subject_id = $schedule->classSubject->subject_id;
        $this->teacher_id = $schedule->classSubject->teacher_id;
        $this->day = $schedule->day;
        $this->start_time = $schedule->start_time->format('H:i');
        $this->end_time = $schedule->end_time->format('H:i');
        $this->room = $schedule->room;
        
        $this->isEditMode = true;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        $activeYear = AcademicYear::where('is_active', true)->first();
        $semester = $activeYear ? $activeYear->semester : 'ganjil';
        $yearId = $activeYear ? $activeYear->id : 1;

        // Find or create class subject
        $classSubject = ClassSubject::firstOrCreate([
            'class_id' => $this->selectedClass,
            'subject_id' => $this->subject_id,
            'teacher_id' => $this->teacher_id,
            'academic_year_id' => $yearId,
            'semester' => $semester,
        ]);

        if ($this->isEditMode) {
            $schedule = Schedule::findOrFail($this->schedule_id);
            $schedule->update([
                'class_subject_id' => $classSubject->id,
                'day' => $this->day,
                'start_time' => $this->start_time,
                'end_time' => $this->end_time,
                'room' => $this->room,
            ]);
            session()->flash('message', 'Jadwal berhasil diperbarui.');
        } else {
            Schedule::create([
                'class_subject_id' => $classSubject->id,
                'day' => $this->day,
                'start_time' => $this->start_time,
                'end_time' => $this->end_time,
                'room' => $this->room,
            ]);
            session()->flash('message', 'Jadwal baru berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function deleteSchedule($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();
        session()->flash('message', 'Jadwal berhasil dihapus.');
    }

    public function render()
    {
        $classes = SchoolClass::orderBy('level')->orderBy('name')->get();
        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $teachers = Teacher::with('user')->where('status', 'Aktif')->get();

        $schedules = [];
        if ($this->selectedClass) {
            $schedules = Schedule::with(['classSubject.subject', 'classSubject.teacher.user'])
                ->whereHas('classSubject', function ($query) {
                    $query->where('class_id', $this->selectedClass);
                })
                ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                ->orderBy('start_time')
                ->get()
                ->groupBy('day');
        }

        return view('livewire.admin.jadwal.index', [
            'classes' => $classes,
            'subjects' => $subjects,
            'teachers' => $teachers,
            'schedules' => $schedules,
            'days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']
        ])->extends('layouts.app');
    }
}
