<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BranchMessage;

class BranchMessageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|array',
            'branch_id.*' => 'exists:branches,id',
            'title' => 'required|string',
            'message' => 'required|string',
            'expiry' => 'required|in:never,1_hour,1_day,1_week,1_month',
        ]);

        foreach ($request->branch_id as $branchId) {
            BranchMessage::create([
                'branch_id' => $branchId,
                'title' => $request->title,
                'message' => $request->message,
                'expiry' => $request->expiry,
            ]);
        }

        return redirect()->route('admin.settings')->with('success', 'تم إرسال الرسالة بنجاح');
    }
}
