<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticate(Request $request)
{
    // 1. التحقق من المدخلات
    $credentials = $request->validate([
        'email' => 'required|email', 
        'password' => 'required',
    ]);

    // 2. محاولة تسجيل الدخول
    if (Auth::attempt($credentials)) {
        
        // تعريف متغير المستخدم لتجنب الخطأ
        $user = Auth::user(); 

        // 3. التحقق من حالة الحظر (Blocked)
        if ($user->status === 'blocked') {

        $email = $user->email; // نحفظ الإيميل لنعرفه
            Auth::logout(); // تسجيل الخروج فوراً

            // نضع الإيميل في السيسشن لنعرفه في الصفحة القادمة
            session(['blocked_email' => $email]);

            // إنشاء رابط صفحة الدعم الفني
            $url = route('account.suspended');
            
            // تسجيل محاولة الدخول الفاشلة في الـ Log (اختياري إذا أنشأت الجدول)
            // \App\Models\AccessLog::create(['user_id' => $user->id, 'reason' => 'محاولة دخول بحساب محظور']);

            // إضافة الرابط للرسالة (استخدمنا وسم <a> مع تنسيق بسيط)
         $message = "Ce compte est actuellement bloqué pour des raisons de sécurité. Vous pouvez <a href='$url' class='font-bold underline text-indigo-700 hover:text-indigo-900'>cliquer ici pour soumettre une demande de révision</a> ";

            return redirect()->route('login')->withErrors([
                'email' => $message
            ]);
        }

        // 4. تجديد الجلسة للأمان
        $request->session()->regenerate();

        // 5. التوجيه حسب الدور (Role)
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('customer.dashboard');
    }

    // 6. في حال فشل البيانات
    return back()->withErrors([
        'email' => 'Les données saisies ne correspondent pas à nos enregistrements',
    ]);
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
