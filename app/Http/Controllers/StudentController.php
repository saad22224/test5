<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Branch;      // ✅ أضف هذا السطر
use App\Models\Batch;       // ✅ أضف هذا السطر
use App\Models\Course;      // ✅ أضف هذا السطر
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // ده كمان محتاجه للصور
use Illuminate\Support\Facades\Log;
use App\Models\LostCard;
use App\Models\ExamRetake;
use App\Services\TransactionLogger;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    // في StudentController.php - دالة store

    public function store(Request $request)
    {
        // ✅ أضف validation للكورسات
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'batch_id' => 'required|exists:batches,id',
            'phone' => [
                'required',
                'string',
                'size:11',
                'regex:/^[0-9]{11}$/',
                'unique:students,phone'
            ],
            'parent_phone' => 'required|string',
            'national_id' => [
                'required',
                'string',
                'size:14',
                'regex:/^[0-9]{14}$/',
                'unique:students,national_id'
            ],
            'total_amount' => 'required|numeric',
            'paid_amount' => 'required|numeric',
            'deposit_paid_status' => 'required|in:paid,not_paid',
            'status' => 'required|in:نشط,منسحب',
            'certificate' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',

            // ✅ هنا المهم
            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id',
        ], [
            'phone.size' => 'رقم التليفون يجب أن يكون 11 رقم',
            'phone.regex' => 'رقم التليفون يجب أن يحتوي على أرقام فقط',
            'phone.unique' => 'رقم التليفون هذا مسجل من قبل',
            'national_id.size' => 'الرقم القومي يجب أن يكون 14 رقم',
            'national_id.regex' => 'الرقم القومي يجب أن يحتوي على أرقام فقط',
            'national_id.unique' => 'الرقم القومي هذا مسجل من قبل',
        ]);

        // حساب المبلغ المتبقي
        $remainingAmount = $validated['total_amount'] - $validated['paid_amount'];

        // تحديد قيمة deposit_amount
        $depositAmount = 0;
        if ($request->deposit_paid_status === 'paid') {
            $batch = \App\Models\Batch::find($request->batch_id);
            $depositAmount = $batch ? $batch->reservation_fee : 0;
        }

        // تحديد حالة المستلزمات
        $requirementsStatus = 'لا';
        $requirementsAmount = 0;
        $requirementsTotalAmount = 0;

        // 🔧 إصلاح: التحقق بشكل صريح من القيمة '1' بدلاً من الاعتماد على truthiness
        if ($request->has('requirements_paid_status') && ($request->requirements_paid_status === '1' || $request->requirements_paid_status === 1)) {
            $batch = \App\Models\Batch::find($request->batch_id);
            if ($batch && $batch->requirements_price) {
                $requirementsAmount = $batch->requirements_price;
                $requirementsTotalAmount = $batch->requirements_price;
                $requirementsStatus = 'دفع';
            }
        }

        // تحديد حالة الإفادة
        $certificateTaken = 0;
        $certificateAmount = 0;
        if ($request->certificate === 'استلم') {
            $certificateTaken = 1;
            $batch = \App\Models\Batch::find($request->batch_id);
            $certificateAmount = $batch ? $batch->certificate_price : 0;
        }

        $student = new Student();
        $student->name = $validated['name'];
        $student->branch_id = $validated['branch_id'];
        $student->batch_id = $validated['batch_id'];
        $student->phone = $validated['phone'];
        $student->parent_phone = $validated['parent_phone'];
        $student->national_id = $validated['national_id'];
        // ✅ تعيين تاريخ الاشتراك تلقائيًا إلى التاريخ الحالي
        $student->subscription_date = now()->toDateString();
        $student->total_amount = $validated['total_amount'];
        // ✅ المتصفح يرسل المبلغ المدفوع شاملاً الإضافات، لذا لا نضيفها في الخلفية
        $student->paid_amount = $validated['paid_amount'];
        // ✅ المبلغ المتبقي يجب أن يكون (الإجمالي + الإضافات) - المدفوع ليظل ثابتاً عند الإضافات الفورية
        $initialFinalTotal = $validated['total_amount'] + $depositAmount + $requirementsAmount + $certificateAmount;
        if ($request->has('courses') && is_array($request->courses)) {
            $initialFinalTotal += \App\Models\Course::whereIn('id', $request->courses)->sum('price');
        }
        $student->remaining_amount = max(0, $initialFinalTotal - $validated['paid_amount']);
        $student->deposit_amount = $depositAmount;
        $student->status = $validated['status'];

        // الحقول الجديدة
        $student->requirements = $requirementsStatus;
        $student->requirements_amount = $requirementsAmount;
        $student->requirements_total_amount = $requirementsTotalAmount;
        $student->certificate_taken = $certificateTaken;
        $student->certificate_amount = $certificateAmount;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('students', 'public');
            $student->image = $imagePath;
        }

        $student->save();

        // ✅ حفظ الكورسات
        if ($request->has('courses') && is_array($request->courses)) {
            $student->courses()->attach($request->courses);
        }

        // ✅ تسجيل النشاطات المالية عند إضافة الطالب
        $this->logStudentCreationActivities(
            $student,
            $validated['paid_amount'],
            $depositAmount,
            $requirementsAmount,
            $certificateAmount,
            $request->courses ?? []
        );

        // 🔥 الحل: أرجع JSON بدل redirect
        return response()->json([
            'success' => true,
            'message' => 'تم إضافة الطالب بنجاح',
            'student' => $student->load(['batch', 'courses', 'lostCards'])
        ]);
    }
    public function studentStatistics()
    {
        $branches = Branch::all();
        $batches = Batch::all();

        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'نشط')->count();
        $withdrawnStudents = Student::where('status', 'منسحب')->count();

        // ✅ جلب الطلاب مع العلاقات
        $students = collect();

        // ✅ حساب الإحصائيات لكل طالب
        foreach ($students as $student) {
            // جدية الحجز
            $student->reservation_fee = $student->batch ? $student->batch->reservation_fee : 0;

            // إجمالي الكورسات
            $student->courses_total = $student->courses->sum('price');

            // ✅ حساب تكلفة بدل الفاقد - باستخدام العمود price
            $student->total_lost_card_cost = $student->lostCards->sum('price');
            $student->lost_card_count = $student->lostCards->count();

            // ✅ حساب تكلفة إعادة الامتحان
            $student->total_exam_retake_cost = $student->examRetakes->sum('price');
            $student->exam_retake_count = $student->examRetakes->count();

            // ✅ السعر النهائي (مع كل الإضافات)
            $student->final_total = (float)$student->total_amount +
                (float)$student->reservation_fee +
                (float)$student->courses_total +
                (float)$student->total_lost_card_cost +
                (float)$student->total_exam_retake_cost +
                (float)($student->certificate_amount ?? 0);
        }

        return view('admin.student-statistics', compact(
            'branches',
            'batches',
            'totalStudents',
            'activeStudents',
            'withdrawnStudents',
            'students'
        ));
    }
    public function update(Request $request, Student $student)
    {
        DB::beginTransaction();

        try {
            $student->loadMissing('courses');
            $oldDepositAmount = (float) ($student->deposit_amount ?? 0);
            $oldRequirementsAmount = (float) ($student->requirements_amount ?? 0);
            $oldCertificateAmount = (float) ($student->certificate_amount ?? 0);
            $oldCourses = $student->courses->map(function ($course) {
                return [
                    'id' => $course->id,
                    'name' => $course->name,
                    'price' => (float) $course->price,
                ];
            });

            // 1. التحقق من الصحة
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'batch_id' => 'required|exists:batches,id',
                'phone' => [
                    'required',
                    'string',
                    'size:11',
                    'regex:/^[0-9]{11}$/',
                    'unique:students,phone,' . $student->id
                ],
                'parent_phone' => 'nullable|string|max:20',
                'national_id' => [
                    'required',
                    'string',
                    'size:14',
                    'regex:/^[0-9]{14}$/',
                    'unique:students,national_id,' . $student->id
                ],
                'subscription_date' => 'required|date',
                'total_amount' => 'required|numeric|min:0',
                'paid_amount' => 'required|numeric|min:0',
                // 🟢 FIX: جعل الحقل اختيارياً حيث سيتم حسابه في الخلفية
                'deposit_amount' => 'nullable|numeric|min:0',
                'status' => 'required|in:نشط,منسحب',
                'requirements_paid_status' => 'nullable|string',
                'certificate' => 'nullable|in:استلم,لا',
                'image' => 'nullable|image|max:2048',
            ], [
                'phone.size' => 'رقم التليفون يجب أن يكون 11 رقم',
                'phone.regex' => 'رقم التليفون يجب أن يحتوي على أرقام فقط',
                'phone.unique' => 'رقم التليفون هذا مسجل من قبل',
                'national_id.size' => 'الرقم القومي يجب أن يكون 14 رقم',
                'national_id.regex' => 'الرقم القومي يجب أن يحتوي على أرقام فقط',
                'national_id.unique' => 'الرقم القومي هذا مسجل من قبل',
            ]);

            // 2. جلب بيانات الدفعة
            $batch = Batch::findOrFail($request->batch_id);

            // 🟢 FIX: تحديث قيمة جدية الحجز بناءً على الاختيار
            if ($request->input('deposit_paid_status') === 'paid') {
                // إذا كان "مدفوع"، استخدم قيمة الدفعة
                $validated['deposit_amount'] = $batch->reservation_fee ?? 0;
            } else {
                // إذا كان "لم يدفع"، اجعل القيمة صفر
                $validated['deposit_amount'] = 0;
            }

            // 3. حساب الزيادات
            $extra = 0;

            // المستلزمات
            // 🔧 إصلاح: التحقق بشكل صريح من القيمة '1' بدلاً من الاعتماد على وجود الحقل فقط
            if ($request->has('requirements_paid_status') && ($request->requirements_paid_status === '1' || $request->requirements_paid_status === 1)) {
                $requirementsPrice = $batch->requirements_price ?? 0;
                $extra += $requirementsPrice;
                $validated['requirements_amount'] = $requirementsPrice;
                $validated['requirements_total_amount'] = $requirementsPrice;
            } else {
                $validated['requirements_amount'] = 0;
                $validated['requirements_total_amount'] = 0;
            }

            // الإفادة
            if ($request->certificate === 'استلم') {
                $certificatePrice = $batch->certificate_price ?? 0;
                $extra += $certificatePrice;
                $validated['certificate_taken'] = 1;
                $validated['certificate_amount'] = $certificatePrice;
                // ❌ أزلنا إضافة المبلغ المدفوع هنا لأن الفرونت يرسله مضافاً بالفعل
            } else {
                $validated['certificate_taken'] = 0;
                $validated['certificate_amount'] = 0;
                // ❌ أزلنا خصم المبلغ المدفوع هنا لأن الفرونت يرسله مخصوماً بالفعل
            }

            // 4. تحديث المبلغ الإجمالي
            // total_amount يمثل سعر الاشتراك الأساسي للدفعة فقط
            $validated['total_amount'] = (float) $request->total_amount;

            // 5. حساب المتبقي الحقيقي (الإجمالي الجديد شامل الإضافات - المدفوع الجديد شامل الإضافات)
            // نستخدم $extra الذي يحسب الزيادات في الإفادة والمستلزمات
            $currentFinalTotal = $validated['total_amount'] + ($student->reservation_fee ?? 0) + $student->courses->sum('price') + $student->total_lost_card_cost + $student->total_exam_retake_cost + $extra;
            $validated['remaining_amount'] = max(0, $currentFinalTotal - $validated['paid_amount']);

            // 6. تحديث branch_id
            $validated['branch_id'] = $batch->branch_id;

            // 7. معالجة الصورة
            if ($request->hasFile('image')) {
                if ($student->image && Storage::disk('public')->exists($student->image)) {
                    Storage::disk('public')->delete($student->image);
                }
                $path = $request->file('image')->store('students', 'public');
                $validated['image'] = $path;
            }

            // 8. تحديث بيانات الطالب
            $student->update($validated);

            // ✅ تحديث الكورسات
            $newCourseIds = [];
            if ($request->has('courses') && is_array($request->courses)) {
                $newCourseIds = array_map('intval', $request->courses);
                $student->courses()->sync($newCourseIds);
            } else {
                $student->courses()->detach(); // حذف جميع الكورسات إذا لم يتم اختيار أي شيء
            }

            $newCourses = collect();
            if (!empty($newCourseIds)) {
                $newCourses = Course::whereIn('id', $newCourseIds)->get(['id', 'name', 'price'])
                    ->map(function ($course) {
                        return [
                            'id' => $course->id,
                            'name' => $course->name,
                            'price' => (float) $course->price,
                        ];
                    });
            }

            $this->logStudentAdjustmentActivities(
                $student,
                $oldDepositAmount,
                (float) ($validated['deposit_amount'] ?? 0),
                $oldRequirementsAmount,
                (float) ($validated['requirements_amount'] ?? 0),
                $oldCertificateAmount,
                (float) ($validated['certificate_amount'] ?? 0),
                $oldCourses,
                $newCourses
            );

            DB::commit();

            // 9. إرجاع JSON response
            return response()->json([
                'success' => true,
                'message' => 'تم تحديث البيانات بنجاح',
                'student' => $student->fresh()->load('courses', 'batch')
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'خطأ في التحقق من البيانات',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Error updating student: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    private function logStudentAdjustmentActivities(
        Student $student,
        float $oldDepositAmount,
        float $newDepositAmount,
        float $oldRequirementsAmount,
        float $newRequirementsAmount,
        float $oldCertificateAmount,
        float $newCertificateAmount,
        $oldCourses,
        $newCourses
    ) {
        $now = now();

        $addAmountChangeLog = function ($delta, $incomeCategory, $expenseCategory, $incomeNote, $expenseNote) use ($student, $now) {
            if (abs($delta) < 0.0001) {
                return;
            }

            TransactionLogger::forStudent(
                $student,
                $delta > 0 ? 'income' : 'expense',
                $delta > 0 ? $incomeCategory : $expenseCategory,
                (float) abs($delta),
                $delta > 0 ? $incomeNote : $expenseNote,
                $now
            );
        };

        $addAmountChangeLog(
            $newDepositAmount - $oldDepositAmount,
            'reservation_fee',
            'reservation_fee_cancelled',
            'إضافة/زيادة جدية الحجز للطالب: ' . $student->name,
            'إلغاء/خصم جدية الحجز للطالب: ' . $student->name
        );

        $addAmountChangeLog(
            $newRequirementsAmount - $oldRequirementsAmount,
            'requirements',
            'requirements_cancelled',
            'إضافة/زيادة المستلزمات للطالب: ' . $student->name,
            'إلغاء/خصم المستلزمات للطالب: ' . $student->name
        );

        $addAmountChangeLog(
            $newCertificateAmount - $oldCertificateAmount,
            'certificate',
            'certificate_cancelled',
            'إضافة/زيادة الإفادة للطالب: ' . $student->name,
            'إلغاء/خصم الإفادة للطالب: ' . $student->name
        );

        $oldCourses = collect($oldCourses);
        $newCourses = collect($newCourses);
        $oldCourseIds = $oldCourses->pluck('id')->all();
        $newCourseIds = $newCourses->pluck('id')->all();

        $removedCourses = $oldCourses->whereIn('id', array_diff($oldCourseIds, $newCourseIds))->values();
        $addedCourses = $newCourses->whereIn('id', array_diff($newCourseIds, $oldCourseIds))->values();

        if ($removedCourses->isNotEmpty()) {
            $removedTotal = (float) $removedCourses->sum('price');
            TransactionLogger::forStudent(
                $student,
                'expense',
                'courses_cancelled',
                $removedTotal,
                'إلغاء كورسات للطالب: ' . $student->name . ' (' . $removedCourses->pluck('name')->implode('، ') . ')',
                $now
            );
        }

        if ($addedCourses->isNotEmpty()) {
            $addedTotal = (float) $addedCourses->sum('price');
            TransactionLogger::forStudent(
                $student,
                'income',
                'courses_added',
                $addedTotal,
                'إضافة كورسات للطالب: ' . $student->name . ' (' . $addedCourses->pluck('name')->implode('، ') . ')',
                $now
            );
        }
    }

    public function getStudentsData(Request $request)
    {
        $query = Student::with(['batch', 'courses', 'lostCards', 'examRetakes']);

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('national_id', 'LIKE', "%{$search}%");
            });
        }

        $statsQuery = clone $query;
        $total = $statsQuery->count();
        $active = (clone $statsQuery)->where('status', 'نشط')->count();
        $withdrawn = (clone $statsQuery)->where('status', 'منسحب')->count();
        $totalPayments = clone $statsQuery;

        $students = $query->latest('id')->paginate(20);

        return response()->json([
            'students' => $students,
            'statistics' => [
                'total' => $total,
                'active' => $active,
                'withdrawn' => $withdrawn,
                'totalPayments' => $totalPayments->sum('paid_amount')
            ]
        ]);
    }

    public function processPayment(Request $request, $id)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01'
        ]);

        try {
            // اختيار الطالب مع العلاقات اللازمة لحساب المتبقي الفعلي
            $student = Student::with(['batch', 'courses', 'lostCards'])->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'الطالب غير موجود'
            ], 404);
        }

        $amount = (float) $validated['amount'];

        // حساب المتبقي الفعلي
        $reservationFee = $student->batch ? (float) ($student->batch->reservation_fee ?? 0) : 0.0;
        $coursesTotal = (float) ($student->courses ? $student->courses->sum('price') : 0);
        $lostCardsTotal = (float) ($student->lostCards ? $student->lostCards->sum('price') : 0);
        $retakesTotal = (float) ($student->examRetakes ? $student->examRetakes->sum('price') : 0);
        $certificateAmount = (float) ($student->certificate_amount ?? 0);

        $finalTotal = (float) $student->total_amount + $reservationFee + $coursesTotal + $lostCardsTotal + $retakesTotal + $certificateAmount;
        $remainingAmount = $finalTotal - (float) $student->paid_amount;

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

            // تحديث المدفوع
            $student->paid_amount += $amount;
            // تحديث المتبقي المحفوظ في جدول الطلاب
            $student->remaining_amount = max(0, $finalTotal - (float) $student->paid_amount);
            $student->save();

            // تسجيل جدية الحجز إذا تم سدادها بهذه الدفعة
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

        } catch (\Exception $e) {
            Log::error('Error processing admin payment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تسجيل الدفعة'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل الدفعة بنجاح',
            'new_paid_amount' => (float) $student->paid_amount,
            'new_remaining_amount' => (float) $student->remaining_amount
        ]);
    }

    private function logStudentCreationActivities(
        Student $student,
        float $paidAmount,
        float $depositAmount,
        float $requirementsAmount,
        float $certificateAmount,
        $selectedCourseIds = []
    ) {
        try {
            $courseIds = is_array($selectedCourseIds) ? $selectedCourseIds : [];
            $courses = collect();
            $coursesTotal = 0.0;

            if (!empty($courseIds)) {
                $courses = Course::whereIn('id', $courseIds)->get(['id', 'name', 'price']);
                $coursesTotal = (float) $courses->sum('price');
            }

            $remainingPaid = (float) $paidAmount;
            $hasLogs = false;

            // توزيع الدفعة الأولى على البنود بشكل واضح داخل النشاطات
            $items = [
                [
                    'category' => 'reservation_fee',
                    'label' => 'دفع جدية الحجز',
                    'amount' => max(0, (float) $depositAmount),
                    'notes' => 'دفع جدية الحجز للطالب: ' . $student->name,
                ],
                [
                    'category' => 'requirements',
                    'label' => 'دفع المستلزمات',
                    'amount' => max(0, (float) $requirementsAmount),
                    'notes' => 'دفع مستلزمات الطالب: ' . $student->name,
                ],
                [
                    'category' => 'certificate',
                    'label' => 'دفع الإفادة',
                    'amount' => max(0, (float) $certificateAmount),
                    'notes' => 'دفع الإفادة للطالب: ' . $student->name,
                ],
                [
                    'category' => 'courses',
                    'label' => 'دفع الكورسات',
                    'amount' => max(0, $coursesTotal),
                    'notes' => 'دفع كورسات الطالب: ' . $student->name . ($courses->isNotEmpty() ? ' (' . $courses->pluck('name')->implode('، ') . ')' : ''),
                ],
                [
                    'category' => 'subscription_initial',
                    'label' => 'دفع الاشتراك عند الإضافة',
                    'amount' => max(0, (float) $student->total_amount),
                    'notes' => 'دفع اشتراك الطالب عند الإضافة: ' . $student->name,
                ],
            ];

            foreach ($items as $item) {
                if ($remainingPaid <= 0) {
                    break;
                }
                if ($item['amount'] <= 0) {
                    continue;
                }

                $paidForItem = min($remainingPaid, $item['amount']);
                if ($paidForItem > 0) {
                    TransactionLogger::forStudent(
                        $student,
                        'income',
                        $item['category'],
                        (float) $paidForItem,
                        $item['notes'] . ' | المبلغ: ' . number_format($paidForItem, 2),
                        now()
                    );
                    $hasLogs = true;
                    $remainingPaid -= $paidForItem;
                }
            }

            // أي مبلغ متبقي غير مصنف يتسجل كبند إضافي
            if ($remainingPaid > 0) {
                TransactionLogger::forStudent(
                    $student,
                    'income',
                    'additional_payment',
                    (float) $remainingPaid,
                    'دفعة إضافية عند إضافة الطالب: ' . $student->name . ' | المبلغ: ' . number_format($remainingPaid, 2),
                    now()
                );
                $hasLogs = true;
            }

            // تسجيل نشاط "إضافة الطالب" حتى لو لم يتم دفع أي مبلغ
            if (!$hasLogs) {
                TransactionLogger::forStudent(
                    $student,
                    'income',
                    'student_created',
                    0.0,
                    'إضافة طالب جديد: ' . $student->name,
                    now()
                );
            }
        } catch (\Exception $e) {
            Log::error('Error logging student creation activities: ' . $e->getMessage());
        }
    }
    public function addLostCard(Request $request, $id)
    {
        try {
            $student = Student::with(['batch'])->findOrFail($id);

            // التحقق من وجود الدفعة
            if (!$student->batch) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا توجد دفعة مرتبطة بالطالب'
                ], 400);
            }

            // سعر بدل الفاقد من الدفعة
            $lostCardPrice = $student->batch->lost_card_price ?? 50.00;

            // إضافة سجل بدل الفاقد
            $lostCard = LostCard::create([
                'student_id' => $student->id,
                'batch_id' => $student->batch_id,
                'price' => $lostCardPrice,
            ]);

            // ✅ تحديث المبلغ المدفوع للطالب (إضافة سعر البدل الفاقد)
            $student->paid_amount = $student->paid_amount + $lostCardPrice;
            $student->save();

            // ✅ تسجيل المعاملة المالية (Transaction)
            TransactionLogger::forStudent(
                $student,
                'income',
                'lost_card',
                (float) $lostCardPrice,
                'بدل فاقد كرنيه - ' . $student->name,
                now()
            );

            // حساب إجمالي تكلفة البدل الفاقد
            $totalLostCardCost = LostCard::where('student_id', $student->id)
                ->sum('price');

            // تحديث بيانات الطالب (اختياري)
            $student->load(['batch', 'courses', 'lostCards']);

            return response()->json([
                'success' => true,
                'message' => 'تم إضافة بدل فاقد وتحديث المبلغ المدفوع بنجاح',
                'lost_card' => $lostCard,
                'student' => $student,
                'total_lost_card_cost' => $totalLostCardCost,
                'lost_card_count' => $student->lostCards()->count(),
                'new_paid_amount' => $student->paid_amount
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeLostCard($studentId, $lostCardId)
    {
        DB::beginTransaction();

        try {
            $student = Student::findOrFail($studentId);
            $lostCard = LostCard::where('student_id', $studentId)->findOrFail($lostCardId);
            $lostCardPrice = (float) ($lostCard->price ?? 0);

            // عكس إضافة بدل الفاقد من المدفوع
            $student->paid_amount = max(0, ((float) $student->paid_amount) - $lostCardPrice);
            $student->save();

            // تسجيل حركة عكسية في النشاطات المالية
            TransactionLogger::forStudent(
                $student,
                'expense',
                'lost_card_cancelled',
                $lostCardPrice,
                'حذف بدل فاقد كرنيه - ' . $student->name,
                now()
            );

            $lostCard->delete();

            $student->load(['batch', 'courses', 'lostCards']);
            $totalLostCardCost = (float) $student->lostCards->sum('price');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف بدل الفاقد بنجاح',
                'student' => $student,
                'total_lost_card_cost' => $totalLostCardCost,
                'lost_card_count' => $student->lostCards()->count(),
                'new_paid_amount' => $student->paid_amount
            ]);
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'الطالب أو بدل الفاقد غير موجود'
            ], 404);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء حذف بدل الفاقد: ' . $e->getMessage()
            ], 500);
        }
    }
    public function addExamRetake(Request $request, $id)
    {
        try {
            $student = Student::with(['batch'])->findOrFail($id);

            if (!$student->batch) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا توجد دفعة مرتبطة بالطالب'
                ], 400);
            }

            // سعر إعادة الامتحان من الدفعة
            $retakePrice = (float) ($student->batch->exam_retake_price ?? 0);
            if ($retakePrice <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'سعر إعادة الامتحان غير محدد لهذه الدفعة. يرجى تحديده أولاً من إعدادات الدفعة.'
                ], 400);
            }

            // إضافة سجل إعادة الامتحان
            $examRetake = ExamRetake::create([
                'student_id' => $student->id,
                'batch_id' => $student->batch_id,
                'price' => $retakePrice,
            ]);

            // تحديث المبلغ المدفوع للطالب
            $student->paid_amount = $student->paid_amount + $retakePrice;
            $student->save();

            // تسجيل المعاملة المالية (Transaction)
            TransactionLogger::forStudent(
                $student,
                'income',
                'exam_retake',
                $retakePrice,
                'إعادة امتحان - ' . $student->name,
                now()
            );

            // حساب الإجمالي
            $totalRetakeCost = ExamRetake::where('student_id', $student->id)->sum('price');
            $retakeCount = ExamRetake::where('student_id', $student->id)->count();

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل إعادة الامتحان وتحديث المبلغ المدفوع بنجاح',
                'exam_retake' => $examRetake,
                'total_retake_cost' => $totalRetakeCost,
                'retake_count' => $retakeCount,
                'new_paid_amount' => $student->paid_amount
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeExamRetake($studentId, $retakeId)
    {
        DB::beginTransaction();

        try {
            $student = Student::findOrFail($studentId);
            $retake = ExamRetake::where('student_id', $studentId)->findOrFail($retakeId);
            $retakePrice = (float) ($retake->price ?? 0);

            // عكس إضافة إعادة الامتحان من المدفوع
            $student->paid_amount = max(0, ((float) $student->paid_amount) - $retakePrice);
            $student->save();

            // تسجيل حركة عكسية في النشاطات المالية
            TransactionLogger::forStudent(
                $student,
                'expense',
                'exam_retake_cancelled',
                $retakePrice,
                'حذف إعادة امتحان - ' . $student->name,
                now()
            );

            $retake->delete();

            $student->load(['batch', 'courses', 'lostCards', 'examRetakes']);
            $totalRetakeCost = (float) $student->examRetakes->sum('price');
            $retakeCount = $student->examRetakes->count();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف إعادة الامتحان بنجاح',
                'student' => $student,
                'total_retake_cost' => $totalRetakeCost,
                'retake_count' => $retakeCount,
                'new_paid_amount' => $student->paid_amount
            ]);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'الطالب أو سجل الإعادة غير موجود'
            ], 404);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء حذف إعادة الامتحان: ' . $e->getMessage()
            ], 500);
        }
    }
    public function getBranchCourses($branchId)
    {
        try {
            // التحقق من وجود الفرع
            $branch = Branch::find($branchId);
            if (!$branch) {
                return response()->json(['error' => 'الفرع غير موجود'], 404);
            }

            // جلب جميع الدفعات التابعة للفرع
            $batchIds = Batch::where('branch_id', $branchId)->pluck('id');

            // إذا لم يكن هناك دفعات، أرجع مصفوفة فارغة
            if ($batchIds->isEmpty()) {
                return response()->json([]);
            }

            // جلب الكورسات التابعة لهذه الدفعات
            $courses = Course::whereIn('batch_id', $batchIds)
                ->where('is_active', 1)
                ->get(['id', 'name', 'price']);

            return response()->json($courses);

        } catch (\Exception $e) {
            return response()->json(['error' => 'حدث خطأ: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $student = Student::findOrFail($id);

            // حذف الصورة إذا وجدت
            if ($student->image && Storage::disk('public')->exists($student->image)) {
                Storage::disk('public')->delete($student->image);
            }

            // حذف العلاقات (الكورسات، بدل الفاقد، المعاملات المالية)
            $student->courses()->detach();
            $student->lostCards()->delete();
            $student->examRetakes()->delete();
            // يمكن أيضاً حذف المعاملات المالية إذا لزم الأمر: Transaction::where('student_id', $id)->delete();

            $student->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف الطالب بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء الحذف: ' . $e->getMessage()
            ], 500);
        }
    }
}
