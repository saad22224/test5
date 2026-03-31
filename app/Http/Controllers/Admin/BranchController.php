<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class BranchController extends Controller
{
    /**
     * إضافة فرع جديد
     */
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'branch_name' => 'required|string|max:255',
            'manager_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6',
        ], [
            'branch_name.required' => 'اسم الفرع مطلوب',
            'manager_name.required' => 'اسم المدير مطلوب',
            'phone.required' => 'رقم الهاتف مطلوب',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
            'reservation_fee.required' => 'جدية الحجز مطلوبة', // ← إضافة
            'reservation_fee.numeric' => 'جدية الحجز يجب أن تكون رقم', // ← إضافة
            'reservation_fee.min' => 'جدية الحجز يجب أن تكون صفر أو أكثر', // ← إضافة
        ]);

        try {
            // حفظ الفرع الجديد
            Branch::create([
                'name' => $validated['branch_name'],
                'manager_name' => $validated['manager_name'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'status' => 'active',
            ]);

            return redirect()->route('admin.settings')
                ->with('success', 'تم إضافة الفرع بنجاح');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء إضافة الفرع: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * تعديل فرع موجود
     */
    public function update(Request $request, $id)
    {
        // Validation
        $validated = $request->validate([
            'branch_name' => 'required|string|max:255',
            'manager_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:6',
        ], [
            'branch_name.required' => 'اسم الفرع مطلوب',
            'manager_name.required' => 'اسم المدير مطلوب',
            'phone.required' => 'رقم الهاتف مطلوب',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
        ]);

        try {
            $branch = Branch::findOrFail($id);

            // تحديث البيانات
            $branch->name = $validated['branch_name'];
            $branch->manager_name = $validated['manager_name'];
            $branch->phone = $validated['phone'];

            // تحديث كلمة المرور فقط لو اتكتبت
            if (!empty($validated['password'])) {
                $branch->password = Hash::make($validated['password']);
            }

            $branch->save();

            // ✅ التحقق من نوع الطلب
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => 'تم تحديث بيانات الفرع بنجاح',
                    'branch' => [
                        'id' => $branch->id,
                        'name' => $branch->name,
                        'manager_name' => $branch->manager_name,
                        'phone' => $branch->phone,
                    ]
                ]);
            }

            // في حالة الطلب العادي (مش AJAX)
            return redirect()->route('admin.settings')
                ->with('success', 'تم تحديث بيانات الفرع بنجاح');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => 'خطأ في البيانات المدخلة',
                    'errors' => $e->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
                
        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => 'حدث خطأ أثناء التحديث: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء التحديث: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * حذف فرع
     */
    public function destroy($id)
    {
        try {
            $branch = Branch::findOrFail($id);
            $branch->delete();
            return response()->json(['success' => 'تم حذف الفرع بنجاح']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'حدث خطأ أثناء الحذف: ' . $e->getMessage()], 500);
        }
    }
}