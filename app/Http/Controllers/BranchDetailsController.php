<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Student;
use App\Models\Batch;

class BranchDetailsController extends Controller
{
    public function show(Request $request)
    {
        $branchId = $request->branch;
        $batchId = $request->batch;

        if (!$branchId) {
            return redirect()->route('admin.dashboard')
                           ->with('error', 'يرجى اختيار فرع');
        }

        $branch = Branch::find($branchId);
        
        if (!$branch) {
            return redirect()->route('admin.dashboard')
                           ->with('error', 'الفرع المطلوب غير موجود');
        }

        $allBranches = Branch::all();
        $allBatches = Batch::where('branch_id', $branchId)->get();
        
        $studentsQuery = Student::where('branch_id', $branchId);
        
        if ($batchId && $batchId !== 'all') {
            $studentsQuery->where('batch_id', $batchId);
        }
        
        // ✅ إضافة جلب الكورسات، بدل الفاقد، وإعادة الامتحان
        $students = $studentsQuery->with(['batch', 'courses', 'lostCards', 'examRetakes'])->get();
        
        // الحسابات ستتم تلقائياً عبر الـ Accessors الموجودة في موديل Student

        $batches = Batch::where('branch_id', $branchId)->get();
        $totalExpenses = 0;

        // ✅ حساب الدخل الكلي الحقيقي من كل المصادر
        $totalIncome = 0;
        foreach ($students as $student) {
            // المبلغ المدفوع من الاشتراك الأساسي
            $totalIncome += $student->paid_amount ?? 0;
            // // جدية الحجز المدفوعة
            // $totalIncome += $student->deposit_amount ?? 0;
            // // المستلزمات المدفوعة
            // $totalIncome += $student->requirements_amount ?? 0;
            // // الكورسات (يفترض أنها مدفوعة بالكامل عند إضافتها)
            // $totalIncome += $student->courses->sum('price');
            // // بدل الفاقد (يفترض أنه مدفوع بالكامل عند إضافته)
            // $totalIncome += $student->lostCards->sum('price');
            // // الإفادة (إذا كانت مدفوعة)
            // if ($student->certificate_taken && $student->batch) {
            //     $totalIncome += $student->batch->certificate_price ?? 0;
            // }
        }

        $totalStudents = $students->count();
        $activeStudents = $students->where('status', 'نشط')->count(); 
        $withdrawnStudents = $students->where('status', 'منسحب')->count();
        
        $netProfit = $totalIncome - $totalExpenses;

        $monthlyStats = $this->calculateMonthlyStats($branchId, $batchId);

        \Log::info('Branch Details Debug', [
            'branch_id' => $branchId,
            'batch_id' => $batchId,
            'total_income_with_reservation' => $totalIncome,
            'total_students' => $totalStudents,
            'active_students' => $activeStudents,
            'withdrawn_students' => $withdrawnStudents,
        ]);

        return view('admin.branch-details', compact(
            'branch',
            'students',
            'batches',
            'allBranches',
            'allBatches',
            'totalIncome',
            'totalExpenses',
            'totalStudents',
            'activeStudents',
            'withdrawnStudents',
            'netProfit',
            'monthlyStats'
        ));
    }

    /**
     * حساب الإحصائيات الشهرية للفرع مع فلترة الدفعة
     */
    private function calculateMonthlyStats($branchId, $batchId = null)
    {
        $months = [];
        $income = [];
        $expenses = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->locale('ar')->translatedFormat('F Y');
            $months[] = $monthName;
            
            $incomeQuery = Student::where('branch_id', $branchId)
                ->whereYear('subscription_date', $date->year)
                ->whereMonth('subscription_date', $date->month)
                ->with('batch');
            
            if ($batchId && $batchId !== 'all') {
                $incomeQuery->where('batch_id', $batchId);
            }
            
            // ✅ جلب الطلاب مع كل العلاقات اللازمة للحساب الصحيح
            $studentsInMonth = $incomeQuery->with(['courses', 'lostCards'])->get();
            
            $monthIncome = 0;
            foreach ($studentsInMonth as $student) {
                // ✅ استخدام نفس منطق الحساب الصحيح للدخل
                // المبلغ المدفوع من الاشتراك الأساسي
                $monthIncome += $student->paid_amount ?? 0;
                // جدية الحجز المدفوعة
                // $monthIncome += $student->deposit_amount ?? 0;
                // // المستلزمات المدفوعة
                // $monthIncome += $student->requirements_amount ?? 0;
                // // الكورسات
                // $monthIncome += $student->courses->sum('price');
                // // بدل الفاقد
                // $monthIncome += $student->lostCards->sum('price');
                // // الإفادة
                // if ($student->certificate_taken && $student->batch) {
                //     $monthIncome += $student->batch->certificate_price ?? 0;
                // }
            }
            
            $income[] = (float) $monthIncome;
            $expenses[] = 0;
        }

        return [
            'labels' => $months,
            'income' => $income,
            'expenses' => $expenses
        ];
    }
    public function showAllBranches()
    {
        $branches = Branch::with(['batches', 'students'])->get();
        return view('admin.branch-details-all', compact('branches'));
    }
}
