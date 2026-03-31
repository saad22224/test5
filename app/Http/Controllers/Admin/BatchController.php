<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class BatchController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'annual_price' => 'required|numeric|min:0',
            'reservation_fee' => 'required|numeric|min:0',
            'periodic_amount' => 'nullable|numeric|min:0',
            'period_months' => 'nullable|integer|min:1|max:12',
            'requirements_price' => 'nullable|numeric|min:0',
            'certificate_price' => 'nullable|numeric|min:0',
            'lost_card_price' => 'nullable|numeric|min:0',
            'exam_retake_price' => 'nullable|numeric|min:0',
        ]);

        try {
            Batch::create([
                'name' => $validated['name'],
                'branch_id' => $validated['branch_id'],
                'annual_price' => $validated['annual_price'],
                'reservation_fee' => $validated['reservation_fee'],
                'periodic_amount' => $validated['periodic_amount'] ?? null,
                'period_months' => $validated['period_months'] ?? null,
                'requirements_price' => $validated['requirements_price'] ?? 0,
                'certificate_price' => $validated['certificate_price'] ?? 0,
                'lost_card_price' => $validated['lost_card_price'] ?? 0,
                'exam_retake_price' => $validated['exam_retake_price'] ?? 0,
                'status' => 'active',
            ]);

            return redirect()->route('admin.settings')
                ->with('success', 'تم إضافة الدفعة بنجاح');
                
        } catch (\Exception $e) {
            Log::error('Error creating batch: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'حدث خطأ: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function update(Request $request, $batch)
    {
        try {
            // تسجيل البيانات المستلمة للتشخيص
            Log::info('Batch update request received', [
                'batch_id' => $batch,
                'request_data' => $request->all()
            ]);

            // التحقق من الصحة
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'branch_id' => 'required|exists:branches,id',
                'annual_price' => 'required|numeric|min:0',
                'reservation_fee' => 'required|numeric|min:0',
                'periodic_amount' => 'nullable|numeric|min:0',
                'period_months' => 'nullable|integer|min:1|max:12',
                'requirements_price' => 'nullable|numeric|min:0',
                'certificate_price' => 'nullable|numeric|min:0',
                'lost_card_price' => 'nullable|numeric|min:0',
                'exam_retake_price' => 'nullable|numeric|min:0',
            ]);

            // جلب الدفعة
            $batchModel = Batch::findOrFail($batch);
            
            Log::info('Batch found, updating...', ['batch_id' => $batchModel->id]);

            // تحديث البيانات
            $batchModel->update([
                'name' => $validated['name'],
                'branch_id' => $validated['branch_id'],
                'annual_price' => $validated['annual_price'],
                'reservation_fee' => $validated['reservation_fee'],
                'periodic_amount' => $validated['periodic_amount'] ?? null,
                'period_months' => $validated['period_months'] ?? null,
                'requirements_price' => $validated['requirements_price'] ?? 0,
                'certificate_price' => $validated['certificate_price'] ?? 0,
                'lost_card_price' => $validated['lost_card_price'] ?? 0,
                'exam_retake_price' => $validated['exam_retake_price'] ?? 0,
            ]);

            Log::info('Batch updated successfully', ['batch_id' => $batchModel->id]);

            // إرجاع JSON response
            return response()->json([
                'success' => true,
                'message' => 'تم تحديث بيانات الدفعة بنجاح',
                'batch' => $batchModel->fresh()
            ]);

        } catch (ValidationException $e) {
            Log::error('Validation error updating batch', [
                'errors' => $e->errors()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'خطأ في التحقق من البيانات',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Batch not found', ['batch_id' => $batch]);
            
            return response()->json([
                'success' => false,
                'error' => 'الدفعة غير موجودة'
            ], 404);
            
        } catch (\Exception $e) {
            Log::error('Error updating batch', [
                'batch_id' => $batch,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getByBranch($branch_id) 
    {
        try {
            $batches = Batch::where('branch_id', $branch_id)
                            ->where('status', 'active')
                            ->select('id', 'name', 'annual_price', 'reservation_fee')
                            ->get();
            return response()->json($batches);
        } catch (\Exception $e) {
            Log::error('Error getting batches by branch: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function toggleStatus(Request $request, $batch)
    {
        try {
            $batchModel = Batch::findOrFail($batch);
            
            $newStatus = $request->input('status', 'inactive');
            $batchModel->status = $newStatus;
            $batchModel->save();
            
            return response()->json([
                'success' => true,
                'message' => 'تم تغيير حالة الدفعة بنجاح',
                'status' => $newStatus
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error toggling batch status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $batch = Batch::findOrFail($id);
            $batch->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف الدفعة بنجاح'
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting batch: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'حدث خطأ أثناء حذف الدفعة: ' . $e->getMessage()
            ], 500);
        }
    }
}