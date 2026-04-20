<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // دالة عرض صفحة الدخول
    public function showLogin()
    {
        return view('login'); // تأكدي أن لديكِ ملف اسمه login.blade.php
    }

    // دالة معالجة الدخول
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('students'); // سيوجهك لصفحة الطلاب بعد الدخول
        }

        return back()->withErrors([
            'email' => 'البيانات المدخلة غير مطابقة لسجلاتنا.',
        ]);
    }

    // دالة تسجيل الخروج
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}