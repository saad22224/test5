<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Batch;
use App\Models\Student;
use App\Models\Transaction;
use App\Services\TransactionLogger;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class BranchDashboardController extends Controller
{
    /**
     * عرض صفحة إحصائيات الشهر
     */
    public function monthlyStatistics()
    {
        $branch = auth('branch')->user();
        if (!$branch) {
            abort(403, 'غير مصرح لك بالوصول');
        }
        
        $branchId = $branch->id;
        
        // جلب جميع الدفعات الخاصة بالفرع
        $batches = Batch::where('branch_id', $branchId)->get();
        
        // تعيين قيم افتراضية
        $total = 0;
        $new = 0;
        $withdrawn = 0;
        
        return view('user.monthly-statistics', compact('batches', 'total', 'new', 'withdrawn'));
    }
    
    /**
     * API لجلب بيانات الشهر حسب الدفعة والشهر المختار
     */
    public function getMonthlyData(Request $request)
    {
        $branch = auth('branch')->user();
        
        if (!$branch) {
            return response()->json([
                'success' => false,
                'message' => 'الرجاء تسجيل الدخول'
            ], 401);
        }
        
        $branchId = $branch->id;
        $batchId = $request->get('batch_id');
        $month = $request->get('month');
        $year = date('Y');

        // Get active batch IDs for filtering if no specific batch is selected
        $activeBatchIds = Batch::where('branch_id', $branchId)
            ->where('status', 'active')
            ->pluck('id');
        
        // ===== حساب عدد الطلاب =====
        
        // إجمالي طلاب الدفعة
        $totalBatchStudents = Student::where('branch_id', $branchId)
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
            ->when(!$batchId, fn($q) => $q->whereIn('batch_id', $activeBatchIds))
            ->count();
        
        // الطلاب الجدد في الشهر المحدد
        $newStudents = Student::where('branch_id', $branchId)
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
            ->when(!$batchId, fn($q) => $q->whereIn('batch_id', $activeBatchIds))
            ->when($month, function($q) use ($month, $year) {
                $q->whereMonth('created_at', $month)
                  ->whereYear('created_at', $year);
            })
            ->count();
        
        // الطلاب المنسحبون في الشهر المحدد
        $withdrawnStudents = Student::where('branch_id', $branchId)
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
            ->when(!$batchId, fn($q) => $q->whereIn('batch_id', $activeBatchIds))
            ->where('status', 'منسحب')
            ->when($month, function($q) use ($month, $year) {
                $q->whereMonth('updated_at', $month)
                  ->whereYear('updated_at', $year);
            })
            ->count();
        
        // ===== حساب البيانات المالية =====
        
        // إجمالي الدخل من اشتراكات الطلاب
        $totalIncome = Student::where('branch_id', $branchId)
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
            ->when(!$batchId, fn($q) => $q->whereIn('batch_id', $activeBatchIds))
            ->when($month, function($q) use ($month, $year) {
                $q->whereMonth('subscription_date', $month)
                  ->whereYear('subscription_date', $year);
            })
            ->sum('paid_amount');
        
        // إجمالي المصروفات
        $totalExpenses = 0;
        if (Schema::hasTable('transactions')) {
            try {
                $totalExpenses = Transaction::where('branch_id', $branchId)
                    ->where('type', 'expense')
                    ->where(function ($q) {
                        $q->whereNull('category')
                          ->orWhere('category', 'not like', '%_cancelled');
                    })
                    ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
                    ->when(!$batchId, function($q) use ($activeBatchIds) {
                        $q->where(function($sub) use ($activeBatchIds) {
                            $sub->whereNull('batch_id')
                                ->orWhereIn('batch_id', $activeBatchIds);
                        });
                    })
                    ->when($month, function($q) use ($month, $year) {
                        $q->whereMonth('transaction_date', $month)
                          ->whereYear('transaction_date', $year);
                    })
                    ->sum('amount');
            } catch (\Exception $e) {
                Log::error('Error fetching expenses: ' . $e->getMessage());
            }
        }
        
        // صافي الربح
        $netProfit = $totalIncome - $totalExpenses;
        
        // ===== بيانات الرسم البياني (اختياري) =====
        $chartData = [
            'categories' => ['الشهر المحدد'],
            'income' => [(float) $totalIncome],
            'expenses' => [(float) $totalExpenses]
        ];
        
        return response()->json([
            'success' => true,
            'totalBatchStudents' => $totalBatchStudents,
            'newStudents' => $newStudents,
            'withdrawnStudents' => $withdrawnStudents,
            'totalIncome' => (float) $totalIncome,
            'totalExpenses' => (float) $totalExpenses,
            'netProfit' => (float) $netProfit,
            'chartData' => $chartData
        ]);
    }
    
    // ===== باقي الدوال الموجودة =====
    
    public function financialInfo()
    {
        $branch = auth('branch')->user();
        
        if (!$branch) {
            return redirect()->route('login')->with('error', 'الرجاء تسجيل الدخول');
        }
        
        $batches = Batch::where('branch_id', $branch->id)->get();
        
        return view('user.financial-info', compact('batches', 'branch'));
    }
    
    public function getFinancialData(Request $request)
    {
        $branch = auth('branch')->user();
        
        if (!$branch) {
            return response()->json([
                'success' => false,
                'message' => 'الرجاء تسجيل الدخول'
            ], 401);
        }
        
        $branchId = $branch->id;
        $batchId = $request->get('batch_id');
        $month = $request->get('month');
        $date = $request->get('date');
        $year = date('Y');

        // Get active batch IDs
        $activeBatchIds = Batch::where('branch_id', $branchId)
            ->where('status', 'active')
            ->pluck('id');
        
        $incomeQuery = Student::where('branch_id', $branchId);
        
        if ($batchId) {
            $incomeQuery->where('batch_id', $batchId);
        } else {
            $incomeQuery->whereIn('batch_id', $activeBatchIds);
        }
        
        if ($date) {
            $incomeQuery->whereDate('subscription_date', $date);
        } else if ($month) {
            $incomeQuery->whereMonth('subscription_date', $month)
                        ->whereYear('subscription_date', $year);
        }
        
        $totalIncome = $incomeQuery->sum('paid_amount');
        
        $totalExpenses = 0;
        $savedAmount = 0;
        $expenses = [];
        
        if (Schema::hasTable('transactions')) {
            try {
                $expensesQuery = Transaction::where('branch_id', $branchId)
                                            ->where('type', 'expense')
                                            ->where(function ($q) {
                                                $q->whereNull('category')
                                                  ->orWhere('category', 'not like', '%_cancelled');
                                            });
                
                if ($batchId) {
                    $expensesQuery->where('batch_id', $batchId);
                } else {
                    $expensesQuery->where(function($q) use ($activeBatchIds) {
                        $q->whereNull('batch_id')
                          ->orWhereIn('batch_id', $activeBatchIds);
                    });
                }
                
                if ($date) {
                    $expensesQuery->whereDate('transaction_date', $date);
                } else if ($month) {
                    $expensesQuery->whereMonth('transaction_date', $month)
                                    ->whereYear('transaction_date', $year);
                }
                
                $expensesCollection = $expensesQuery->orderBy('transaction_date', 'desc')->get();
                
                $totalExpenses = $expensesCollection->sum('amount');
                $savedAmount = $expensesCollection->where('category', 'ادخار')->sum('amount');
                
                $expenses = $expensesCollection->map(function($transaction) {
                    return [
                        'id' => $transaction->id,
                        'category' => $transaction->category ?? 'غير محدد',
                        'amount' => (float) $transaction->amount,
                        'notes' => $transaction->notes,
                        'transaction_date' => $transaction->transaction_date
                    ];
                })->values()->toArray();
                
            } catch (\Exception $e) {
                Log::error('Error fetching transactions: ' . $e->getMessage());
            }
        }
        
        $netAmount = $totalIncome - $totalExpenses;
        
        return response()->json([
            'success' => true,
            'totalIncome' => (float) $totalIncome,
            'totalExpenses' => (float) $totalExpenses,
            'netAmount' => (float) $netAmount,
            'savedAmount' => (float) $savedAmount,
            'chartData' => [
                'income' => (float) $totalIncome,
                'expenses' => (float) $totalExpenses
            ],
            'expenses' => $expenses
        ]);
    }
    
    public function storeExpense(Request $request)
    {
        $branch = auth('branch')->user();
        
        if (!$branch) {
            return response()->json([
                'success' => false,
                'message' => 'الرجاء تسجيل الدخول'
            ], 401);
        }
        
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'transaction_date' => 'required|date',
            'batch_id' => 'nullable|exists:batches,id'
        ]);
        
        if ($request->batch_id) {
            $batch = Batch::where('id', $request->batch_id)
                         ->where('branch_id', $branch->id)
                         ->first();
            
            if (!$batch) {
                return response()->json([
                    'success' => false,
                    'message' => 'الدفعة المحددة غير صحيحة'
                ], 400);
            }
        }
        
        if (!Schema::hasTable('transactions')) {
            return response()->json([
                'success' => false,
                'message' => 'جدول المصروفات غير موجود في قاعدة البيانات'
            ], 500);
        }
        
        try {
            $expense = Transaction::create([
                'branch_id' => $branch->id,
                'batch_id' => $request->batch_id,
                'amount' => $request->amount,
                'type' => 'expense',
                'category' => $request->category,
                'notes' => $request->notes,
                'transaction_date' => $request->transaction_date,
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'تم حفظ المصروف بنجاح',
                'expense' => $expense
            ]);
        } catch (\Exception $e) {
            Log::error('Error storing expense: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء حفظ المصروف: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function deleteExpense($id)
    {
        $branch = auth('branch')->user();
        
        if (!$branch) {
            return response()->json([
                'success' => false,
                'message' => 'الرجاء تسجيل الدخول'
            ], 401);
        }
        
        if (!Schema::hasTable('transactions')) {
            return response()->json([
                'success' => false,
                'message' => 'جدول المصروفات غير موجود'
            ], 500);
        }
        
        try {
            $expense = Transaction::where('id', $id)
                                 ->where('branch_id', $branch->id)
                                 ->where('type', 'expense')
                                 ->first();
            
            if (!$expense) {
                return response()->json([
                    'success' => false,
                    'message' => 'المصروف غير موجود'
                ], 404);
            }
            
            $expense->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'تم حذف المصروف بنجاح'
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting expense: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء حذف المصروف'
            ], 500);
        }
    }
    
    public function index()
    {
        $branch = auth('branch')->user();
        
        if (!$branch) {
            return redirect()->route('login')->with('error', 'يجب تسجيل الدخول أولاً');
        }

        // جلب الدفعات النشطة فقط
        $batches = Batch::where('branch_id', $branch->id)
            ->where('status', 'active')
            ->get();
        
        $activeBatchIds = $batches->pluck('id');
        
        // حساب الإحصائيات من الدفعات النشطة فقط
        $totalStudents = Student::whereIn('batch_id', $activeBatchIds)->count();
        
        $withdrawnStudents = Student::whereIn('batch_id', $activeBatchIds)
            ->where('status', 'منسحب')
            ->count();
        
        $activeStudents = Student::whereIn('batch_id', $activeBatchIds)
            ->where('status', 'نشط')
            ->count();

        return view('user.index', compact(
            'batches',
            'branch',
            'totalStudents',
            'activeStudents',
            'withdrawnStudents'
        ));
    }

    /**
     * جلب إحصائيات جميع الدفعات النشطة (AJAX)
     */
    public function getAllActiveStatistics()
    {
        try {
            $branch = auth('branch')->user();
            
            if (!$branch) {
                return response()->json([
                    'error' => 'غير مصرح',
                    'totalStudents' => 0,
                    'withdrawnStudents' => 0,
                    'activeStudents' => 0
                ], 401);
            }

            // جلب جميع الدفعات النشطة للفرع
            $activeBatchIds = Batch::where('branch_id', $branch->id)
                ->where('status', 'active')
                ->pluck('id');
            
            // حساب الإحصائيات من جميع الدفعات النشطة فقط
            $totalStudents = Student::whereIn('batch_id', $activeBatchIds)->count();
            
            $withdrawnStudents = Student::whereIn('batch_id', $activeBatchIds)
                ->where('status', 'منسحب')
                ->count();
            
            $activeStudents = Student::whereIn('batch_id', $activeBatchIds)
                ->where('status', 'نشط')
                ->count();
            
            return response()->json([
                'totalStudents' => $totalStudents,
                'withdrawnStudents' => $withdrawnStudents,
                'activeStudents' => $activeStudents
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'حدث خطأ: ' . $e->getMessage(),
                'totalStudents' => 0,
                'withdrawnStudents' => 0,
                'activeStudents' => 0
            ], 500);
        }
    }
    
    public function getBatchStatistics($batchId)
    {
        try {
            $branch = auth('branch')->user();
            
            if (!$branch) {
                return response()->json([
                    'error' => 'غير مصرح',
                    'totalStudents' => 0,
                    'withdrawnStudents' => 0,
                    'activeStudents' => 0
                ], 401);
            }

            // التحقق من وجود الدفعة وأنها تابعة للفرع
            $batch = Batch::where('id', $batchId)
                ->where('branch_id', $branch->id)
                ->first();
            
            if (!$batch) {
                return response()->json([
                    'error' => 'الدفعة غير موجودة',
                    'totalStudents' => 0,
                    'withdrawnStudents' => 0,
                    'activeStudents' => 0
                ], 404);
            }
            
            // التحقق من أن الدفعة نشطة
            if ($batch->status !== 'active') {
                return response()->json([
                    'error' => 'هذه الدفعة غير نشطة',
                    'totalStudents' => 0,
                    'withdrawnStudents' => 0,
                    'activeStudents' => 0
                ], 403);
            }
            
            // حساب الإحصائيات للدفعة المحددة
            $totalStudents = Student::where('batch_id', $batchId)->count();
            
            $withdrawnStudents = Student::where('batch_id', $batchId)
                ->where('status', 'منسحب')
                ->count();
            
            $activeStudents = Student::where('batch_id', $batchId)
                ->where('status', 'نشط')
                ->count();
            
            return response()->json([
                'totalStudents' => $totalStudents,
                'withdrawnStudents' => $withdrawnStudents,
                'activeStudents' => $activeStudents
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'حدث خطأ: ' . $e->getMessage(),
                'totalStudents' => 0,
                'withdrawnStudents' => 0,
                'activeStudents' => 0
            ], 500);
        }
    }

    public function studentStatistics()
    {
        $branch = auth('branch')->user();
        
        $batches = Batch::where('branch_id', $branch->id)->get();
        $branchBatches = Batch::where('branch_id', $branch->id)->get();

        $totalStudents = Student::where('branch_id', $branch->id)->count();
        $activeStudents = Student::where('branch_id', $branch->id)
                                 ->where('status', 'نشط')->count();
        $withdrawnStudents = Student::where('branch_id', $branch->id)
                                    ->where('status', 'منسحب')->count();

        // تم تغيير جلب الطلاب ليكون عبر API لتسريع الصفحة
        $students = collect();

        return view('user.student-statistics', compact(
            'batches',
            'branchBatches',
            'branch',
            'totalStudents',
            'activeStudents',
            'withdrawnStudents',
            'students'
        ));
    }
    
    public function getStudentsData(Request $request)
    {
        try {
            $branch = auth('branch')->user();

            $query = Student::with(['batch', 'courses', 'lostCards', 'examRetakes'])
                ->where('branch_id', $branch->id);

            $activeBatchIds = Batch::where('branch_id', $branch->id)
                ->where('status', 'active')
                ->pluck('id');

            if ($request->filled('batch_id')) {
                $query->where('batch_id', $request->batch_id);
            } else {
                $query->where(function($q) use ($activeBatchIds) {
                    $q->whereNull('batch_id')->orWhereIn('batch_id', $activeBatchIds);
                });
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('phone', 'LIKE', "%{$search}%")
                      ->orWhere('national_id', 'LIKE', "%{$search}%");
                });
            }

            $statsQuery = clone $query;
            $total = $statsQuery->count();
            $active = (clone $statsQuery)->where('status', 'نشط')->count();
            $withdrawn = (clone $statsQuery)->where('status', 'منسحب')->count();
            $totalPayments = $statsQuery->sum('paid_amount');

            $students = $query->latest('id')->paginate(20);

            return response()->json([
                'success' => true,
                'students' => $students,
                'statistics' => [
                    'total' => $total,
                    'active' => $active,
                    'withdrawn' => $withdrawn,
                    'totalPayments' => $totalPayments
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error in getStudentsData: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function branchDetails()
    {
        $branch = auth('branch')->user();
        if (!$branch) {
            return redirect()->route('login')->with('error', 'يجب تسجيل الدخول أولاً');
        }

        $batches = Batch::where('branch_id', $branch->id)->get();
        
        return view('user.branch-details', compact('branch', 'batches'));
    }

    /**
     * API لجلب تفاصيل الفرع مع تقسيم الصفحات للطلاب
     */
    public function getBranchDetailsData(Request $request)
    {
        $branch = auth('branch')->user();
        if (!$branch) {
            return response()->json(['success' => false, 'message' => 'غير مصرح'], 401);
        }

        $branchId = $branch->id;
        $year = $request->get('year', date('Y'));
        $month = $request->get('month');
        $search = $request->get('search');

        // ==== 1. استعلام الطلاب ====
        $query = Student::where('branch_id', $branchId);

        if ($month) {
            $query->whereYear('created_at', $year)->whereMonth('created_at', $month);
        } else {
            $query->whereYear('created_at', $year);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('id', 'like', "%$search%");
            });
        }

        // حساب الإحصائيات قبل التقسيم
        $totalStudents = (clone $query)->count();
        $activeStudents = (clone $query)->where('status', 'نشط')->count();
        $withdrawnStudents = (clone $query)->where('status', 'منسحب')->count();

        // جلب الطلاب مع التقسيم (20 في كل صفحة)
        $students = $query->latest()->paginate(20);

        // ==== 2. البيانات المالية (الدخل والمصروفات) ====
        // الدخل (إجمالي المبالغ المدفوعة في الفترة المحددة)
        $incomeQuery = Student::where('branch_id', $branchId);
        if ($month) {
            $incomeQuery->whereYear('created_at', $year)->whereMonth('created_at', $month);
        } else {
            $incomeQuery->whereYear('created_at', $year);
        }
        $totalIncome = (float) $incomeQuery->sum('paid_amount');

        // المصروفات
        $expensesQuery = Transaction::where('branch_id', $branchId)->where('type', 'expense');
        if ($month) {
            $expensesQuery->whereYear('transaction_date', $year)->whereMonth('transaction_date', $month);
        } else {
            $expensesQuery->whereYear('transaction_date', $year);
        }
        
        $totalExpenses = (float) $expensesQuery->sum('amount');
        $expensesDetails = $expensesQuery->latest()->get()->map(function($e) {
            return [
                'type' => $e->category ?? 'مصروف عام',
                'amount' => (float) $e->amount,
                'date' => $e->transaction_date,
                'notes' => $e->notes
            ];
        });

        // ==== 3. بيانات الرسم البياني (أسبوعية إذا كان الشهر محدداً، وإلا شهرية) ====
        $chartData = ['labels' => [], 'income' => [], 'expenses' => []];
        if ($month) {
            // بيانات أسبوعية
            for ($i = 1; $i <= 4; $i++) {
                $chartData['labels'][] = 'الأسبوع ' . $i;
                // تبسيط: سنقسم المبلغ على 4 لأغراض العرض أو نقوم بحساب فعلي
                $chartData['income'][] = round($totalIncome / 4, 2);
                $chartData['expenses'][] = round($totalExpenses / 4, 2);
            }
        }

        return response()->json([
            'success' => true,
            'branch_name' => $branch->name,
            'stats' => [
                'totalStudents' => $totalStudents,
                'activeStudents' => $activeStudents,
                'withdrawnStudents' => $withdrawnStudents,
                'income' => $totalIncome,
                'expenses' => $totalExpenses,
                'netProfit' => $totalIncome - $totalExpenses
            ],
            'students' => $students,
            'expensesDetails' => $expensesDetails,
            'chartData' => $chartData
        ]);
    }
    
    /**
     * معالجة دفع اشتراك طالب
     */
    public function processPayment(Request $request, $id)
    {
        $branch = auth('branch')->user();
        
        if (!$branch) {
            return response()->json([
                'success' => false,
                'message' => 'الرجاء تسجيل الدخول'
            ], 401);
        }
        
        // التحقق من صحة البيانات
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01'
        ]);
        
        try {
            // جلب الطالب والتأكد من أنه ينتمي للفرع مع تحميل العلاقات
            $student = Student::with(['batch', 'courses', 'lostCards', 'examRetakes'])
                ->where('branch_id', $branch->id)
                ->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'الطالب غير موجود أو غير مسموح لك بالوصول إليه'
            ], 404);
        }
        
        $amount = $validated['amount'];
        
        // التحقق من أن المبلغ لا يتجاوز المتبقي
        $reservationFee = $student->batch ? ($student->batch->reservation_fee ?? 0) : 0;
        $coursesTotal = $student->courses ? $student->courses->sum('price') : 0;
        $lostCardsTotal = $student->lostCards ? $student->lostCards->sum('price') : 0;
        $retakesTotal = $student->examRetakes ? $student->examRetakes->sum('price') : 0;
        $certificateAmount = (float) ($student->certificate_amount ?? 0);
        
        $finalTotal = (float)$student->total_amount + (float)$reservationFee + (float)$coursesTotal + (float)$lostCardsTotal + (float)$retakesTotal + (float)$certificateAmount;
        $remainingAmount = $finalTotal - (float)$student->paid_amount;
        
        if ($amount > $remainingAmount) {
            return response()->json([
                'success' => false,
                'message' => 'المبلغ المدخل يتجاوز المبلغ المتبقي (' . number_format($remainingAmount, 2) . ' ج.م)'
            ], 400);
        }
        
        try {
            $reservationFeeFloat = (float) $reservationFee;
            $currentDeposit = (float) ($student->deposit_amount ?? 0);
            $remainingDeposit = max(0, $reservationFeeFloat - $currentDeposit);
            $appliedToDeposit = 0.0;

            // إذا كانت جدية الحجز غير مسددة بالكامل، نغطيها أولاً من الدفعة الحالية
            if ($remainingDeposit > 0 && $amount >= $remainingDeposit) {
                $appliedToDeposit = $remainingDeposit;
                $student->deposit_amount = $reservationFeeFloat;
            }

            $appliedToSubscription = max(0, $amount - $appliedToDeposit);

            // تحديث المبلغ المدفوع
            $student->paid_amount += $amount;
            $student->remaining_amount = max(0, $finalTotal - (float) $student->paid_amount);
            $student->save();
            
            // تسجيل سداد جدية الحجز إذا تمت تغطيتها بهذه الدفعة
            if ($appliedToDeposit > 0) {
                TransactionLogger::forStudent(
                    $student,
                    'income',
                    'reservation_fee',
                    (float) $appliedToDeposit,
                    'سداد جدية الحجز للطالب: ' . $student->name,
                    now()
                );
            }

            // تسجيل الجزء المتبقي كدفعة اشتراك
            if ($appliedToSubscription > 0) {
                TransactionLogger::forStudent(
                    $student,
                    'income',
                    'subscription_payment',
                    (float) $appliedToSubscription,
                    $request->notes ?? ('دفع اشتراك للطالب: ' . $student->name),
                    now()
                );
            }
            
            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل الدفعة بنجاح',
                'new_paid_amount' => (float) $student->paid_amount,
                'new_remaining_amount' => (float) $student->remaining_amount
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error processing payment: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء معالجة الدفعة: ' . $e->getMessage()
            ], 500);
        }
    }

}
