<?php

use App\Models\Student;
use App\Models\Transaction;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('transactions:backfill-students
    {--apply : Persist updates to the database}
    {--limit=500 : Maximum number of candidate transactions to inspect}
    {--min-confidence=85 : Minimum confidence score required to link}
    {--from-date= : Start date (YYYY-MM-DD)}
    {--to-date= : End date (YYYY-MM-DD)}', function () {
    $apply = (bool) $this->option('apply');
    $limit = max(1, (int) $this->option('limit'));
    $minConfidence = max(1, min(100, (int) $this->option('min-confidence')));
    $fromDate = $this->option('from-date');
    $toDate = $this->option('to-date');

    $query = Transaction::query()
        ->whereNull('student_id')
        ->where('type', 'income')
        ->whereIn('category', ['subscription', 'subscription_payment', 'subscription_initial'])
        ->orderByDesc('transaction_date')
        ->orderByDesc('id');

    if (!empty($fromDate)) {
        $query->whereDate('transaction_date', '>=', $fromDate);
    }
    if (!empty($toDate)) {
        $query->whereDate('transaction_date', '<=', $toDate);
    }

    $transactions = $query->limit($limit)->get();

    if ($transactions->isEmpty()) {
        $this->info('No candidate transactions found.');
        return;
    }

    $normalize = function (?string $value): string {
        if ($value === null) {
            return '';
        }
        $value = Str::lower(trim($value));
        $value = preg_replace('/\s+/u', ' ', $value);
        return $value ?? '';
    };

    $extractNameFromNotes = function (?string $notes) {
        if (empty($notes)) {
            return null;
        }

        $patterns = [
            '/للطالب:\s*(.+)$/u',
            '/الطالب(?:\s*عند\s*الإضافة)?:\s*(.+)$/u',
            '/بدل فاقد كرنيه\s*-\s*(.+)$/u',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $notes, $m)) {
                $name = trim($m[1] ?? '');
                return $name !== '' ? $name : null;
            }
        }

        return null;
    };

    $matched = 0;
    $updated = 0;
    $skipped = 0;
    $rows = [];

    foreach ($transactions as $tx) {
        $bestStudent = null;
        $confidence = 0;
        $reason = 'no-safe-match';
        $parsedName = $extractNameFromNotes($tx->notes);

        if ($parsedName !== null) {
            $nameNorm = $normalize($parsedName);
            $nameCandidates = Student::query()
                ->where('branch_id', $tx->branch_id)
                ->when($tx->batch_id, fn ($q) => $q->where('batch_id', $tx->batch_id))
                ->get(['id', 'name', 'branch_id', 'batch_id'])
                ->filter(fn ($s) => $normalize($s->name) === $nameNorm)
                ->values();

            if ($nameCandidates->count() === 1) {
                $bestStudent = $nameCandidates->first();
                $confidence = 100;
                $reason = 'notes-name-exact';
            }
        }

        // Heuristic fallback: only if batch has exactly one student.
        if (!$bestStudent && $tx->batch_id) {
            $batchStudents = Student::query()
                ->where('branch_id', $tx->branch_id)
                ->where('batch_id', $tx->batch_id)
                ->get(['id', 'name']);

            if ($batchStudents->count() === 1) {
                $bestStudent = $batchStudents->first();
                $confidence = 85;
                $reason = 'single-student-in-batch';
            }
        }

        if ($bestStudent && $confidence >= $minConfidence) {
            $matched++;

            if ($apply) {
                $tx->student_id = $bestStudent->id;
                $tx->save();
                $updated++;
            }

            $rows[] = [
                $tx->id,
                $tx->transaction_date,
                $tx->branch_id,
                $tx->batch_id ?? '-',
                number_format((float) $tx->amount, 2),
                $bestStudent->name,
                $confidence,
                $reason,
            ];
        } else {
            $skipped++;
        }
    }

    $this->newLine();
    $this->info($apply ? 'Backfill APPLY mode' : 'Backfill DRY-RUN mode');
    $this->line("Checked: {$transactions->count()} | Matched: {$matched} | Skipped: {$skipped} | Updated: {$updated}");

    if (!empty($rows)) {
        $this->newLine();
        $this->table(
            ['TX_ID', 'Date', 'Branch', 'Batch', 'Amount', 'Student', 'Confidence', 'Reason'],
            $rows
        );
    }

    if (!$apply) {
        $this->newLine();
        $this->warn('No records were changed. Re-run with --apply to persist.');
    }
})->purpose('Approximate backfill: link old subscription transactions to students');
