<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 📊 الإحصائيات الأساسية
        $branches = Branch::withCount('activeStudents')->get();
        $branchesCount = Branch::count();
        $studentsCount = Student::count();
        $activeStudents = Student::where('status', 'نشط')->count();
        $withdrawnStudents = Student::where('status', 'منسحب')->count();

        // 📈 جلب بيانات الرسم البياني
        $chartData = $this->getChartData();

        return view('admin.index', compact(
            'branches',
            'branchesCount',
            'studentsCount',
            'activeStudents',
            'withdrawnStudents',
            'chartData'
        ));
    }

    /**
     * جلب بيانات الرسم البياني مجمعة حسب السنة والشهر والفرع
     */
    private function getChartData()
    {
        $chartData = [];
        $branches = Branch::all();

        // 1️⃣ جلب الدخل الحقيقي من جدول students (paid_amount فقط)
        try {
            $incomeData = DB::table('students')
                ->whereNotNull('branch_id')
                ->where('paid_amount', '>', 0)
                ->select(
                    'branch_id',
                    DB::raw('YEAR(created_at) as year'),
                    DB::raw('MONTH(created_at) as month'),
                    DB::raw('SUM(paid_amount) as total_income')
                )
                ->groupBy('branch_id', 'year', 'month')
                ->get();

            foreach ($incomeData as $income) {
                $year = $income->year;
                $month = $income->month;
                $branchId = $income->branch_id;

                if (!isset($chartData[$year])) {
                    $chartData[$year] = [];
                }
                if (!isset($chartData[$year][$month])) {
                    $chartData[$year][$month] = [];
                }
                if (!isset($chartData[$year][$month][$branchId])) {
                    $chartData[$year][$month][$branchId] = [
                        'students' => 0,
                        'income' => 0,
                        'expenses' => 0
                    ];
                }

                // الدخل من المدفوعات فقط (بدون بدل فاقد)
                $chartData[$year][$month][$branchId]['income'] = floatval($income->total_income);
            }
            
        } catch (\Exception $e) {
            \Log::error('خطأ في جلب الدخل: ' . $e->getMessage());
        }

        // 2️⃣ جلب المصروفات من جدول transactions (نوع expense)
        try {
            $expensesData = DB::table('transactions')
                ->where('type', 'expense')
                ->whereNotNull('branch_id')
                ->select(
                    'branch_id',
                    DB::raw('YEAR(transaction_date) as year'),
                    DB::raw('MONTH(transaction_date) as month'),
                    DB::raw('SUM(amount) as total_expenses')
                )
                ->groupBy('branch_id', 'year', 'month')
                ->get();

            foreach ($expensesData as $expense) {
                $year = $expense->year;
                $month = $expense->month;
                $branchId = $expense->branch_id;

                if (!isset($chartData[$year])) {
                    $chartData[$year] = [];
                }
                if (!isset($chartData[$year][$month])) {
                    $chartData[$year][$month] = [];
                }
                if (!isset($chartData[$year][$month][$branchId])) {
                    $chartData[$year][$month][$branchId] = [
                        'students' => 0,
                        'income' => 0,
                        'expenses' => 0
                    ];
                }

                $chartData[$year][$month][$branchId]['expenses'] = floatval($expense->total_expenses);
            }
        } catch (\Exception $e) {
            \Log::error('خطأ في جلب المصروفات: ' . $e->getMessage());
        }

        // 3️⃣ حساب عدد الطلاب لكل فرع وشهر (من جدول students مباشرة)
        foreach ($branches as $branch) {
            try {
                $students = Student::where('branch_id', $branch->id)
                    ->where('status', 'نشط')
                    ->get();

                foreach ($students as $student) {
                    if ($student->created_at) {
                        $year = $student->created_at->year;
                        $month = $student->created_at->month;
                        
                        if (!isset($chartData[$year])) {
                            $chartData[$year] = [];
                        }
                        if (!isset($chartData[$year][$month])) {
                            $chartData[$year][$month] = [];
                        }
                        if (!isset($chartData[$year][$month][$branch->id])) {
                            $chartData[$year][$month][$branch->id] = [
                                'students' => 0,
                                'income' => 0,
                                'expenses' => 0
                            ];
                        }
                        
                        $chartData[$year][$month][$branch->id]['students']++;
                    }
                }
            } catch (\Exception $e) {
                \Log::error('خطأ في حساب الطلاب للفرع ' . $branch->name . ': ' . $e->getMessage());
            }
        }

        // 4️⃣ التأكد من وجود بيانات لجميع الفروع في كل شهر
        foreach ($chartData as $year => $months) {
            foreach ($months as $month => $branchesData) {
                foreach ($branches as $branch) {
                    if (!isset($chartData[$year][$month][$branch->id])) {
                        $chartData[$year][$month][$branch->id] = [
                            'students' => 0,
                            'income' => 0,
                            'expenses' => 0
                        ];
                    }
                }
            }
        }

        return $chartData;
    }
}