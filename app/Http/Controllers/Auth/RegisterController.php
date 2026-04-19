<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|email:rfc,dns|unique:users',
            'phone' => 'required|numeric|digits:10|unique:users', // ضروري لـ Damane Cash
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 1. إنشاء المستخدم
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'customer', // القيمة الافتراضية
        ]);

        // 2. إنشاء المحفظة المرتبطة به فوراً
        $user->wallet()->create([
            'balance' => 0.00,
            'currency' => 'MAD',
        ]);

        Auth::login($user);

        return redirect()->route('customer.dashboard');
    }
}
