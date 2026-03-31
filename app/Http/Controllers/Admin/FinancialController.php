<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Batch;
use App\Models\Student;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class FinancialController extends Controller
{
    public function getFinancialData(Request $request)
    {
        $branchId = $request->branch_id;
        $batchId = $request->batch_id;
        $month = $request->month;
        $date = $request->date;

        // ✅ حساب الدخل الكلي (شامل كل المدفوعات)
        $studentsQuery = Student::query()
            ->with(['courses', 'lostCards', 'batch'])
            ->when($branchId && $branchId !== 'all', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            })
            ->when($batchId && $batchId !== 'all', function ($q) use ($batchId) {
                $q->where('batch_id', $batchId);
            })
            ->when($date, function ($q) use ($date) {
                $q->whereDate('subscription_date', $date);
            })
            ->when(!$date && $month && $month !== 'all', function ($q) use ($month) {
                $q->whereMonth('subscription_date', $month);
            });

        // حساب إجمالي الدخل من كل المصادر
        $allBranchesIncome = 0;
        $totalRequiredAmount = 0;

        $studentsQuery->chunk(100, function ($students) use (&$allBranchesIncome, &$totalRequiredAmount) {
            foreach ($students as $student) {
                // الاشتراك المدفوع
                $allBranchesIncome += $student->paid_amount ?? 0;

                // حساب المبلغ المطلوب (الإجمالي)
                $studentRequired = $student->total_amount ?? 0;
                
                // إضافة جدية الحجز
                if ($student->batch) {
                    $studentRequired += $student->batch->reservation_fee ?? 0;
                }

                // إضافة الكورسات وبدل الفاقد
                $studentRequired += $student->courses->sum('price');
                $studentRequired += $student->lostCards->sum('price');

                $totalRequiredAmount += $studentRequired;
            }
        });

        // حساب المتبقي الكلي
        $totalRemainingAmount = $totalRequiredAmount - $allBranchesIncome;

        // ✅ حساب المصروفات (معاد استخدامها لحساب الادخار)
        $expensesQuery = Transaction::where('type', 'expense')
            ->where(function ($q) {
                $q->whereNull('category')
                  ->orWhere('category', 'not like', '%_cancelled');
            })
            ->when($branchId && $branchId !== 'all', function ($q) use ($branchId) {
                $q->where('transactions.branch_id', $branchId);
            })
            ->when($batchId && $batchId !== 'all', function ($q) use ($batchId) {
                $q->where('transactions.batch_id', $batchId);
            })
            ->when($date, function ($q) use ($date) {
                $q->whereDate('transaction_date', $date);
            })
            ->when(!$date && $month && $month !== 'all', function ($q) use ($month) {
                $q->whereMonth('transaction_date', $month);
            });

        $allBranchesExpenses = (clone $expensesQuery)->sum('amount');
        $savedAmount = (clone $expensesQuery)->where('category', 'ادخار')->sum('amount');

        // 🆕 جلب تفاصيل المصروفات مع التقسيم
        $expenses = (clone $expensesQuery)
            ->select(
                'transactions.id',
                'transactions.amount',
                'transactions.notes as description',
                'transactions.category',
                'transactions.transaction_date',
                'branches.name as branch_name',
                'batches.name as batch_name'
            )
            ->leftJoin('branches', 'transactions.branch_id', '=', 'branches.id')
            ->leftJoin('batches', 'transactions.batch_id', '=', 'batches.id')
            ->orderBy('transactions.transaction_date', 'desc')
            ->paginate(20);

        // ✅ جلب بيانات كل فرع (مع حساب الدخل الحقيقي)
        $branchesQuery = Branch::query();

        if ($branchId && $branchId !== 'all') {
            $branchesQuery->where('id', $branchId);
        }

        $branches = $branchesQuery->get()->map(function ($branch) use ($month, $batchId, $date) {
            $income = 0;

            // جلب طلاب الفرع
            $students = Student::where('branch_id', $branch->id)
                ->with(['courses', 'lostCards', 'batch'])
                ->when($batchId && $batchId !== 'all', function ($q) use ($batchId) {
                    $q->where('batch_id', $batchId);
                })
                ->when($date, function ($q) use ($date) {
                    $q->whereDate('subscription_date', $date);
                })
                ->when(!$date && $month && $month !== 'all', function ($q) use ($month) {
                    $q->whereMonth('subscription_date', $month);
                })
                ->get();

            // حساب الدخل من كل مصدر
            foreach ($students as $student) {
                $income += $student->paid_amount ?? 0;
            }

            // حساب المصروفات
            $expenses = Transaction::where('branch_id', $branch->id)
                ->where('type', 'expense')
                ->where(function ($q) {
                    $q->whereNull('category')
                      ->orWhere('category', 'not like', '%_cancelled');
                })
                ->when($batchId && $batchId !== 'all', function ($q) use ($batchId) {
                    $q->where('batch_id', $batchId);
                })
                ->when($date, function ($q) use ($date) {
                    $q->whereDate('transaction_date', $date);
                })
                ->when(!$date && $month && $month !== 'all', function ($q) use ($month) {
                    $q->whereMonth('transaction_date', $month);
                })
                ->sum('amount');

            return [
                'name' => $branch->name,
                'income' => $income,
                'expenses' => $expenses
            ];
        });

        return response()->json([
            'all_branches_income' => $allBranchesIncome,
            'all_branches_expenses' => $allBranchesExpenses,
            'total_required_amount' => $totalRequiredAmount,
            'total_remaining_amount' => $totalRemainingAmount,
            'saved_amount' => $savedAmount,
            'branches' => $branches,
            'expenses' => $expenses  // 🆕 إضافة تفاصيل المصروفات
        ]);
        
    }

    public function getAvailableMonths(Request $request)
    {
        $branchId = $request->branch_id;
        $batchId = $request->batch_id;

        // إذا كانت "كل الفروع" و "كل الدفعات"، ارجع كل الشهور
        if (($branchId === 'all' || !$branchId) && ($batchId === 'all' || !$batchId)) {
            return response()->json([1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]);
        }

        // جلب الشهور من جدول students
        $studentsMonths = Student::select(DB::raw('DISTINCT MONTH(subscription_date) as month'))
            ->when($branchId && $branchId !== 'all', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            })
            ->when($batchId && $batchId !== 'all', function ($q) use ($batchId) {
                $q->where('batch_id', $batchId);
            })
            ->whereNotNull('subscription_date')
            ->pluck('month')
            ->toArray();

        // جلب الشهور من جدول transactions
        $transactionsMonths = Transaction::select(DB::raw('DISTINCT MONTH(transaction_date) as month'))
            ->when($branchId && $branchId !== 'all', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            })
            ->when($batchId && $batchId !== 'all', function ($q) use ($batchId) {
                $q->where('batch_id', $batchId);
            })
            ->whereNotNull('transaction_date')
            ->pluck('month')
            ->toArray();

        // دمج الشهور من الجدولين وإزالة التكرار
        $allMonths = array_unique(array_merge($studentsMonths, $transactionsMonths));

        // ترتيب الشهور
        sort($allMonths);

        // إذا لم يكن هناك شهور، ارجع كل الشهور
        if (empty($allMonths)) {
            return response()->json([1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]);
        }

        return response()->json(array_values($allMonths));
    }

    public function getAllBatches()
    {
        $batches = Batch::select('id', 'name', 'branch_id')
            ->orderBy('branch_id')
            ->orderBy('name')
            ->get();

        return response()->json($batches);
    }
    
    public function updateExpense(Request $request, $id)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'category' => 'required|string',
            'notes' => 'nullable|string',
            'transaction_date' => 'required|date',
        ]);

        $transaction = Transaction::findOrFail($id);
        
        if ($transaction->type !== 'expense') {
             return response()->json(['success' => false, 'message' => 'لا يمكن تعديل هذه المعاملة'], 400);
        }

        $transaction->update([
            'amount' => $validated['amount'],
            'category' => $validated['category'],
            'notes' => $validated['notes'],
            'transaction_date' => $validated['transaction_date'],
        ]);

        return response()->json(['success' => true, 'message' => 'تم تعديل المصروف بنجاح']);
    }

    public function deleteExpense($id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->type !== 'expense') {
            return response()->json(['success' => false, 'message' => 'لا يمكن حذف هذه المعاملة'], 400);
        }

        $transaction->delete();

        return response()->json(['success' => true, 'message' => 'تم حذف المصروف بنجاح']);
    }
}
