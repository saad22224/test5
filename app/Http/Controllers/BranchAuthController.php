<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use Illuminate\Support\Facades\Hash;

class BranchAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'password' => 'required'
        ]);
    
        if (auth()->guard('branch')->attempt($request->only('phone', 'password'))) {
            return redirect()->route('branch.home'); // ⬅️ غيّر من branch.dashboard لـ branch.home
        }
    
        return back()->with('error', 'رقم الموبايل أو كلمة المرور غير صحيحة');
    }
    
    public function dashboard()
    {
        $branch = \App\Models\Branch::find(session('branch_id'));
    
        return view('user.index', compact('branch'));
    }
    

    public function logout()
    {
        session()->forget(['branch_id', 'branch_name']);
        return redirect('/login');
    }
    public function showLoginForm()
{
    return view('user.login'); // صفحة تسجيل دخول الفروع عندك
}

}
