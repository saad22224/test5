<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Transaction;

class TransactionLogger
{
    public static function forStudent(
        Student $student,
        string $type,
        string $category,
        float $amount,
        ?string $notes = null,
        $date = null
    ): Transaction {
        return Transaction::create([
            'student_id' => $student->id,
            'branch_id' => $student->branch_id,
            'batch_id' => $student->batch_id,
            'type' => $type,
            'category' => $category,
            'amount' => $amount,
            'transaction_date' => $date ?? now(),
            'notes' => $notes,
        ]);
    }
}
