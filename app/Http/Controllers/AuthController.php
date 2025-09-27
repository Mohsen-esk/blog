<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // نمایش فرم ورود
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // پردازش ورود
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'اطلاعات وارد شده صحیح نیست.',
        ])->onlyInput('email');
    }

    // نمایش فرم ثبت‌نام
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // پردازش ثبت‌نام - بدون محدودیت رمز عبور
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required' // فقط required بدون min و سایر محدودیت‌ها
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'حساب کاربری با موفقیت ایجاد شد!');
    }

    // خروج از سیستم
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
    public function updateProfile(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    auth()->user()->update([
        'name' => $request->name,
    ]);

    return redirect()->back()->with('success', 'نام با موفقیت به‌روزرسانی شد.');
}
}