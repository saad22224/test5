<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $branches = Branch::all();

        $baseQuery = Transaction::query();

        if ($request->filled('branch_id') && $request->branch_id !== 'all') {
            $baseQuery->where('branch_id', $request->branch_id);
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $baseQuery->where('type', $request->type);
        }

        if ($request->filled('date_from')) {
            $baseQuery->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $baseQuery->whereDate('transaction_date', '<=', $request->date_to);
        }

        $summary = (clone $baseQuery)
            ->selectRaw("COUNT(*) as total_records")
            ->selectRaw("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as total_income")
            ->selectRaw("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as total_expense")
            ->first();

        $activities = (clone $baseQuery)
            ->with(['branch:id,name', 'batch:id,name', 'student:id,name'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.activities', compact('branches', 'activities', 'summary'));
    }
}
