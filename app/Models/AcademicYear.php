<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'semester', 'start_date', 'end_date', 'is_active'];

    protected $casts = [
        'is_active'  => 'boolean',
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function classes()
    {
        return $this->hasMany(SchoolClass::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public static function active()
    {
        return static::where('is_active', true)->first();
    }

    public function getFullNameAttribute(): string
    {
        return $this->name . ' - ' . ucfirst($this->semester);
    }
}
