<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    // แสดงหน้าฟอร์มสมัครสมาชิก
    public function create()
    {
        return view('auth.register');
    }

    // จัดการการบันทึกข้อมูลผู้ใช้ใหม่
    public function store(Request $request)
    {
        // 1. ตรวจสอบข้อมูลที่ส่งมา
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. สร้าง User ใหม่ใน Database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // เข้ารหัสผ่านก่อนบันทึก
        ]);

        // 3. สั่งให้ Login ทันทีหลังจากสมัครเสร็จ
        Auth::login($user);

        // 4. เปลี่ยนหน้าไปที่ Dashboard หรือหน้าหลัก
        return redirect('/dashboard'); 
    }
}