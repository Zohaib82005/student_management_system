<?php

namespace App\Models;

use App\Models\TeachingAssignment;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'employee_id',
        'specialization',
        'hire_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'hire_date' => 'date',
        ];
    }

    public function teachingAssignments()
    {
        return $this->hasMany(TeachingAssignment::class);
    }
}
