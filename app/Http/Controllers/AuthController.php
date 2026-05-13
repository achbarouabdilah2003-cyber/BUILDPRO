<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller

{public function register(Request $request)
{
    // 1. التحقق من البيانات
    $request->validate([
        'fullname' => 'required|string|max:100',
        'email' => 'required|string|email|max:100|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ]);

    // 2. الحفظ في قاعدة البيانات
    $user = \App\Models\User::create([
        'fullname' => $request->fullname,
        'email' => $request->email,
        'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        'phone' => $request->phone,
        'address' => $request->address,
    ]);

    // 3. التوجيه لصفحة تسجيل الدخول بدلاً من الدخول التلقائي
    return redirect()->route('login')->with('success', 'Account created! Please login.');
}

    // 2. دالة تسجيل الدخول (التي كانت تسبب الخطأ 404/Bad Method)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }
}
