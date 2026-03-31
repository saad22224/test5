<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Admin\BatchController;
use App\Models\Branch;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BranchDetailsController;
use App\Http\Controllers\BranchAuthController;
use App\Http\Controllers\User\BranchDashboardController;
use App\Http\Controllers\Admin\FinancialController;
use App\Models\LostCard;

// ============================================
// 🔐 صفحات اللوجين للفروع (مفتوحة)
// ============================================
Route::get('/login', [BranchAuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/branch/login', [BranchAuthController::class, 'login'])
    ->name('branch.login.submit');

Route::get('/branch/logout', [BranchAuthController::class, 'logout'])
    ->name('branch.logout');

// ============================================
// 🏢 صفحات الفروع (محمية بـ middleware)
// ============================================
Route::middleware(['branch.auth'])->group(function () {
    
    // الصفحة الرئيسية
    Route::get('/user', [BranchDashboardController::class, 'index'])
        ->name('branch.home');
    
    // المعلومات المالية
    Route::get('/financial-info', [BranchDashboardController::class, 'financialInfo'])
        ->name('branch.financial-info');
    
    Route::get('/branch/financial-data', [BranchDashboardController::class, 'getFinancialData'])
        ->name('branch.financial.data');
    
    Route::post('/branch/expenses/store', [BranchDashboardController::class, 'storeExpense'])
        ->name('branch.expenses.store');
    
    Route::delete('/branch/expenses/{id}', [BranchDashboardController::class, 'deleteExpense'])
        ->name('branch.expenses.delete');
    
    // إحصائيات الطلاب
    Route::get('/student-statistics', [BranchDashboardController::class, 'studentStatistics'])
        ->name('branch.student-statistics');
        
    Route::get('/student-statistics/data', [BranchDashboardController::class, 'getStudentsData'])
        ->name('branch.student-statistics.data');
    
    // 🆕 إحصائيات جميع الدفعات النشطة
    Route::get('/branch/all-active-statistics', [BranchDashboardController::class, 'getAllActiveStatistics'])
        ->name('branch.all-active.statistics');
    
    // إحصائيات دفعة واحدة
    Route::get('/branch/batch-statistics/{batchId}', [BranchDashboardController::class, 'getBatchStatistics'])
        ->name('branch.batch.statistics');
    
    Route::post('/branch/students/{id}/pay', [BranchDashboardController::class, 'processPayment'])
        ->name('branch.students.pay');
    
    // إحصائيات الشهر
    Route::get('/monthly-statistics', [BranchDashboardController::class, 'monthlyStatistics'])
        ->name('branch.monthly-statistics');
    
    Route::get('/monthly-statistics/data', [BranchDashboardController::class, 'getMonthlyData'])
        ->name('branch.monthly-statistics.data');
    
    // تفاصيل الفرع
    Route::get('/branch-details', [BranchDashboardController::class, 'branchDetails'])
        ->name('branch.details');
    
    Route::get('/branch-details/data', [BranchDashboardController::class, 'getBranchDetailsData'])
        ->name('branch.details.data');
});

// ============================================
// 👨‍💼 صفحات الأدمن
// ============================================

// لوجين الأدمن (مفتوح)
Route::prefix('admin')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [AuthController::class, 'login'])->name('admin.login.submit');
});

// صفحات الأدمن (محمية)
Route::prefix('admin')->middleware('admin.auth')->group(function () {

    // 🔥 الصفحة الرئيسية - محدثة
    Route::get('/', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // المعلومات المالية
    Route::get('financial-info', function() {
        $branches = Branch::all();
        return view('admin.financial-info', compact('branches'));
    });
    
    Route::get('api/financial-data', [FinancialController::class, 'getFinancialData']);
    Route::get('api/available-months', [FinancialController::class, 'getAvailableMonths']);
    Route::post('expenses/{id}/update', [FinancialController::class, 'updateExpense'])->name('admin.expenses.update');
    Route::delete('expenses/{id}/delete', [FinancialController::class, 'deleteExpense'])->name('admin.expenses.delete');

    // إحصائيات الطلاب
    Route::get('student-statistics', [\App\Http\Controllers\StudentController::class, 'studentStatistics']);
    Route::get('student-statistics/data', [\App\Http\Controllers\StudentController::class, 'getStudentsData']);
    Route::post('students/{id}/pay', [StudentController::class, 'processPayment'])->name('admin.students.pay');
    Route::get('activities', [\App\Http\Controllers\Admin\ActivityController::class, 'index'])->name('admin.activities');

    // الإعدادات
    Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])
        ->name('admin.settings');

    // الفروع
    Route::post('branch/store', [App\Http\Controllers\Admin\BranchController::class, 'store'])
        ->name('admin.branch.store');
    
    Route::put('branch/{id}', [App\Http\Controllers\Admin\BranchController::class, 'update'])
        ->name('admin.branch.update');
    
    Route::delete('branch/{id}', [App\Http\Controllers\Admin\BranchController::class, 'destroy'])
        ->name('admin.branch.destroy');
    
    // الدفعات
    Route::get('batches', [BatchController::class, 'index'])->name('admin.batches.index');
    Route::get('batches/create', [BatchController::class, 'create'])->name('admin.batches.create');
    Route::post('batches/store', [BatchController::class, 'store'])->name('admin.batches.store');
    Route::put('batches/{batch}', [BatchController::class, 'update'])->name('admin.batches.update');
    Route::post('batches/{batch}/toggle-status', [BatchController::class, 'toggleStatus'])
        ->name('admin.batches.toggle-status');
    Route::delete('batches/{id}', [BatchController::class, 'destroy'])->name('admin.batches.destroy');

    // الكورسات
    Route::get('/courses', [\App\Http\Controllers\CourseController::class, 'index'])->name('admin.courses.index');
    
    // تفاصيل الفروع
    Route::get('/branch-details', [BranchDetailsController::class, 'show'])
        ->name('admin.branch.details');
    
    Route::get('/branch-details-all', [BranchDetailsController::class, 'showAllBranches']);

    // تسجيل الخروج
    Route::get('logout', [AuthController::class, 'logout'])->name('admin.logout');
});

// ============================================
// 📚 routes إضافية (خارج الـ middleware)
// ============================================
Route::post('/students/store', [StudentController::class, 'store'])->name('students.store');
Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
Route::get('/get-batches/{branch_id}', [BatchController::class, 'getByBranch']);
Route::get('/get-branch-courses/{branchId}', [StudentController::class, 'getBranchCourses']);
Route::post('/students/{id}/add-lost-card', [StudentController::class, 'addLostCard'])
    ->name('students.add-lost-card');
Route::delete('/students/{studentId}/lost-cards/{lostCardId}', [StudentController::class, 'removeLostCard'])
    ->name('students.remove-lost-card');
Route::post('/students/{id}/add-exam-retake', [StudentController::class, 'addExamRetake'])
    ->name('students.add-exam-retake');
Route::delete('/students/{studentId}/remove-exam-retake/{retakeId}', [StudentController::class, 'removeExamRetake'])
    ->name('students.remove-exam-retake');

Route::get('/api/batch/{batch}/prices', function($batch) {
    $batch = App\Models\Batch::find($batch);
    return response()->json([
        'requirements_price' => $batch->requirements_price ?? 0,
        'certificate_price' => $batch->certificate_price ?? 0,
        'lost_card_price' => $batch->lost_card_price ?? 0
    ]);
});

// مسارات الكورسات
Route::prefix('admin/courses')->middleware('admin.auth')->name('admin.courses.')->group(function () {
    Route::get('/batch/{batchId}', [\App\Http\Controllers\CourseController::class, 'getCoursesByBatch'])->name('by-batch');
    Route::post('/', [\App\Http\Controllers\CourseController::class, 'store'])->name('store');
    Route::post('/{course}', [\App\Http\Controllers\CourseController::class, 'update'])->name('update');
    Route::patch('/{course}/toggle-status', [\App\Http\Controllers\CourseController::class, 'toggleStatus'])->name('toggle-status');
    Route::delete('/{course}', [\App\Http\Controllers\CourseController::class, 'destroy'])->name('destroy');
});

require __DIR__.'/auth.php';
