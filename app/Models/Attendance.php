<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'class_subject_id', 'date', 'status', 'notes', 'recorded_by'];

    protected $casts = ['date' => 'date'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function classSubject()
    {
        return $this->belongsTo(ClassSubject::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'hadir' => '<span class="badge-success">Hadir</span>',
            'sakit' => '<span class="badge-warning">Sakit</span>',
            'izin'  => '<span class="badge-info">Izin</span>',
            'alpha' => '<span class="badge-danger">Alpha</span>',
            default => '-',
        };
    }
}
