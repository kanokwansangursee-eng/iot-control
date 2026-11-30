<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    // แสดงหน้าฟอร์ม Login
    public function create()
    {
        return view('auth.login');
    }

    // จัดการการตรวจสอบสิทธิ์ (Authentication)
    public function store(Request $request)
    {
        // 1. ตรวจสอบรูปแบบ Input
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2. พยายาม Login ด้วย Email และ Password
        // remember คือการจำการเข้าระบบไว้ (ถ้าต้องการ)
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            
            // สร้าง Session ID ใหม่เพื่อความปลอดภัย (Prevent Session Fixation)
            $request->session()->regenerate();

            // ส่งกลับไปหน้าที่ตั้งใจจะเข้าแต่แรก หรือไปที่ Dashboard
            return redirect()->intended('/dashboard');
        }

        // 3. ถ้า Login ไม่ผ่าน ให้ส่ง Error กลับไปที่หน้าเดิม
        throw ValidationException::withMessages([
            'email' => __('ข้อมูลประจำตัวไม่ถูกต้อง หรือรหัสผ่านผิดพลาด'),
        ]);
    }

    // จัดการการออกจากระบบ (Logout)
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}