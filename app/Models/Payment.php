<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id', 'student_id', 'reference_number', 'amount_paid',
        'payment_date', 'payment_method', 'proof_of_payment',
        'status', 'verified_by', 'notes',
    ];

    protected $casts = [
        'amount_paid'  => 'decimal:2',
        'payment_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($payment) {
            $payment->reference_number = 'PAY-' . strtoupper(uniqid());
        });
        // Setelah payment diverifikasi, update invoice
        static::updated(function ($payment) {
            if ($payment->status === 'verified') {
                $invoice = $payment->invoice;
                $totalPaid = $invoice->payments()->where('status', 'verified')->sum('amount_paid');
                $invoice->amount_paid = $totalPaid;
                $invoice->status = $totalPaid >= $invoice->amount ? 'lunas' : 'cicilan';
                $invoice->save();
            }
        });
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
