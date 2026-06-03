<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'level', 'category', 'credit_hours', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class);
    }
}

