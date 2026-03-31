<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    // بيانات الأدمين
    private $admin_email = "admin@example.com";
    private $admin_password = "123456"; // ممكن تشفره لاحقًا لو حبيت

    // صفحة تسجيل الدخول
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // تحقق من تسجيل الدخول
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
    
        if ($request->email === $this->admin_email && $request->password === $this->admin_password) {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard'); // هنا بيغير الـ URL لـ /admin
        }
        
    
        return back()->withErrors(['email' => 'Invalid credentials']);
    }
    public function logout()
{
    session()->forget('admin_logged_in');
    return redirect()->route('admin.login');
}

}
