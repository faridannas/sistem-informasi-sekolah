<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'class_subject_id', 'semester',
        'daily_score', 'midterm_score', 'final_score',
        'final_grade', 'predicate', 'description', 'inputted_by',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($grade) {
            // Auto-calculate final grade
            if ($grade->daily_score && $grade->midterm_score && $grade->final_score) {
                $grade->final_grade = round(
                    ($grade->daily_score * 0.40) +
                    ($grade->midterm_score * 0.30) +
                    ($grade->final_score * 0.30),
                    2
                );
                $grade->predicate = static::getPredicate($grade->final_grade);
            }
        });
    }

    public static function getPredicate(float $grade): string
    {
        return match (true) {
            $grade >= 90 => 'A',
            $grade >= 80 => 'B',
            $grade >= 70 => 'C',
            $grade >= 60 => 'D',
            default      => 'E',
        };
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function classSubject()
    {
        return $this->belongsTo(ClassSubject::class);
    }

    public function inputter()
    {
        return $this->belongsTo(User::class, 'inputted_by');
    }
}
