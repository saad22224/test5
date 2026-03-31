<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index()
    {
        $branches = Branch::all();
        $branchesCount = Branch::count(); // 👈 هنا العدد
        return view('admin.settings', compact('branches', 'branchesCount'));

    }

    /**
     * Update the specified branch in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateBranch(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'manager_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:8', // Password is optional for update
        ]);

        $branch = Branch::findOrFail($id);

        $branch->name = $request->input('name');
        $branch->manager_name = $request->input('manager_name');
        $branch->phone = $request->input('phone');

        if ($request->filled('password')) {
            $branch->password = Hash::make($request->input('password'));
        }
        $branch->save();

        return redirect()->route('admin.settings')->with('success', 'تم تحديث بيانات الفرع بنجاح!');
    }
}
