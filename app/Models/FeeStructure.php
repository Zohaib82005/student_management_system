<?php

namespace App\Models;

use App\Models\Course;
use App\Models\Department;
use App\Models\FeePayment;
use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    protected $fillable = [
        'department_id',
        'course_id',
        'title',
        'fee_code',
        'amount',
        'due_date',
        'frequency',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'due_date' => 'date',
            'status' => 'boolean',
        ];
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function payments()
    {
        return $this->hasMany(FeePayment::class);
    }
}
