<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Batch;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // عرض صفحة إدارة الكورسات
    public function index()
    {
        $batches = Batch::where('status', 'active')->get();
        return view('courses.index', compact('batches'));
    }

    // جلب كورسات دفعة معينة (API)
    public function getCoursesByBatch($batchId)
    {
        $courses = Course::where('batch_id', $batchId)
            ->withCount('students') // 🟢 إضافة: جلب عدد الطلاب المشتركين
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($courses);
    }

    // إضافة كورس جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0'
        ], [
            'batch_id.required' => 'يجب اختيار الدفعة',
            'batch_id.exists' => 'الدفعة غير موجودة',
            'name.required' => 'يجب إدخال اسم الكورس',
            'price.required' => 'يجب إدخال سعر الكورس',
            'price.numeric' => 'السعر يجب أن يكون رقم',
            'price.min' => 'السعر لا يمكن أن يكون سالب'
        ]);

        $course = Course::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة الكورس بنجاح',
            'course' => $course
        ]);
    }

    // تحديث كورس
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0'
        ], [
            'name.required' => 'يجب إدخال اسم الكورس',
            'price.required' => 'يجب إدخال سعر الكورس',
            'price.numeric' => 'السعر يجب أن يكون رقم',
            'price.min' => 'السعر لا يمكن أن يكون سالب'
        ]);

        $course->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الكورس بنجاح',
            'course' => $course
        ]);
    }

    // تفعيل/إيقاف الكورس
    public function toggleStatus(Course $course)
    {
        $course->update([
            'is_active' => !$course->is_active
        ]);

        $status = $course->is_active ? 'مفعل' : 'موقف';

        return response()->json([
            'success' => true,
            'message' => "تم {$status} الكورس بنجاح",
            'is_active' => $course->is_active
        ]);
    }

    // حذف كورس
    public function destroy(Course $course)
    {
        // التحقق من عدم وجود طلاب مشتركين
        if ($course->students()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف الكورس لوجود طلاب مشتركين فيه'
            ], 422);
        }

        $course->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الكورس بنجاح'
        ]);
    }
}