<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nip', 'full_name', 'gender',
        'birth_date', 'specialization', 'education', 'address', 'status',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function homeroomClass()
    {
        return $this->hasOne(SchoolClass::class, 'homeroom_teacher_id');
    }

    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class);
    }

    public function teaches(ClassSubject $classSubject): bool
    {
        return $this->classSubjects()->where('id', $classSubject->id)->exists();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }
}
