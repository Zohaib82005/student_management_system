<?php

namespace App\Models;

use App\Models\FeeStructure;
use App\Models\Student;
use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    protected $fillable = [
        'student_id',
        'fee_structure_id',
        'receipt_no',
        'amount_due',
        'amount_paid',
        'balance',
        'payment_date',
        'payment_method',
        'status',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'amount_due' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'balance' => 'decimal:2',
            'payment_date' => 'date',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function feeStructure()
    {
        return $this->belongsTo(FeeStructure::class);
    }
}
