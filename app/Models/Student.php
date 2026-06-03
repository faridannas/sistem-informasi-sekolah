<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'class_id', 'academic_year_id', 'nis', 'nisn',
        'full_name', 'nickname', 'gender', 'religion',
        'birth_date', 'birth_place', 'address', 'phone',
        'photo', 'status', 'entry_year',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function parents()
    {
        return $this->belongsToMany(ParentGuardian::class, 'student_parents', 'student_id', 'parent_id')
                    ->withPivot('is_primary');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }
        $initial = urlencode($this->full_name);
        $bg = $this->gender === 'L' ? '3b82f6' : 'ec4899';
        return "https://ui-avatars.com/api/?name={$initial}&background={$bg}&color=fff";
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }
}
