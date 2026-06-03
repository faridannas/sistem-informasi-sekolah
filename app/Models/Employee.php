<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nip', 'full_name', 'gender', 'birth_date',
        'department', 'position', 'employment_type', 'join_date',
        'base_salary', 'bank_account', 'bank_name', 'status',
    ];

    protected $casts = [
        'birth_date'  => 'date',
        'join_date'   => 'date',
        'base_salary' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }
}
