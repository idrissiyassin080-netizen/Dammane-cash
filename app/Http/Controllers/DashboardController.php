<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. جلب بيانات المستخدم المتصل حالياً
        $user = Auth::user();

        // 2. جلب آخر 5 عمليات (إرسال أو استقبال) خاصة بهذا المستخدم
        // نستخدم with('sender', 'receiver') لتجنب مشكلة N+1 query
        $transactions = Transaction::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->with(['sender', 'receiver']) 
            ->latest()
            ->take(3)
            ->get();

        // 3. تمرير البيانات للواجهة (View)
        // تأكد أن ملف الواجهة موجود في resources/views/customer/dashboard.blade.php
        return view('customer.dashboard', compact('user', 'transactions'));
    }
}
