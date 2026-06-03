<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'academic_year_id', 'homeroom_teacher_id',
        'name', 'level', 'major', 'capacity', 'room',
    ];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function homeroomTeacher()
    {
        return $this->belongsTo(Teacher::class, 'homeroom_teacher_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class, 'class_id');
    }

    public function schedules()
    {
        return $this->hasManyThrough(Schedule::class, ClassSubject::class);
    }

    public function getStudentCountAttribute(): int
    {
        return $this->students()->where('status', 'aktif')->count();
    }
}
