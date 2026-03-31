<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class Transaction extends Model
{
    protected $fillable = [
        'branch_id',
        'user_id',
        'student_id',
        'batch_id',
        'type',
        'category',
        'amount',
        'notes',
        'transaction_date'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
