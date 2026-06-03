<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'academic_year_id', 'invoice_number', 'type',
        'description', 'amount', 'amount_paid', 'due_date', 'month', 'status',
    ];

    protected $casts = [
        'amount'      => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'due_date'    => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($invoice) {
            $invoice->invoice_number = static::generateNumber();
        });
    }

    public static function generateNumber(): string
    {
        $prefix = 'INV';
        $year   = date('Y');
        $month  = date('m');
        $count  = static::whereYear('created_at', $year)->count() + 1;
        return "{$prefix}/{$year}/{$month}/" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getRemainingAmountAttribute(): float
    {
        return $this->amount - $this->amount_paid;
    }

    public function scopeUnpaid($query)
    {
        return $query->where('status', '!=', 'lunas');
    }
}
