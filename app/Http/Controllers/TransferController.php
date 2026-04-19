<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Notifications\MoneyReceived;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Pest\Support\Str;

class TransferController extends Controller
{
    public function index()
    {
        // جلب قائمة المستخدمين الآخرين لاختيار المستلم (باستثناء المستخدم الحالي)
        $users = User::where('id', '!=', Auth::id())->get();
        
        return view('customer.transfer', compact('users'));
    }
    /**
     * معالجة عملية تحويل الأموال
     */
    public function store(Request $request)
{
    $request->validate([
        'receiver_phone' => 'required|exists:users,phone',
        'amount' => 'required|numeric|min:1',
    ]);

    $sender = Auth::user();
    $receiver = \App\Models\User::where('phone', $request->receiver_phone)->first();

    if ($receiver) {
    // 2. التحقق مما إذا كان المستفيد مسجلاً مسبقاً لهذا المستخدم
    $exists = \App\Models\Beneficiary::where('user_id', Auth::id())
                ->where('beneficiary_id', $receiver->id)
                ->exists();

    // 3. إذا لم يكن موجوداً، يتم حفظه تلقائياً
    if (!$exists) {
        \App\Models\Beneficiary::create([
            'user_id' => Auth::id(),
            'beneficiary_id' => $receiver->id,
            'nickname' => $receiver->name, // يتم استخدام الاسم كلقب افتراضي
        ]);
    }
}

    if ($sender->wallet->balance < $request->amount) {
        return back()->with('error', 'Votre solde est insuffisant');
    }
    // التحقق مما إذا كان الحساب محظوراً
    if ($receiver->status === 'blocked') {
        return back()->with('error', 'Impossible d\'envoyer de l\'argent : le compte destinataire est suspendu.');
    }

    try {
        DB::transaction(function () use ($sender, $receiver, $request) {
            // 1. تحديث الأرصدة (هذا الجزء يعمل عندك)
            $sender->wallet->decrement('balance', $request->amount);
            $receiver->wallet->increment('balance', $request->amount);

            // 2. إنشاء سجل العملية (هذا الجزء هو سبب عدم ظهورها في الجدول)
            \App\Models\Transaction::create([
                'sender_id'   => $sender->id,
                'receiver_id' => $receiver->id, // ربط العملية بالمرسل ليراها في سجله
                'type' => 'transfer',
                'amount' => $request->amount,
                'reference' => 'DC-' . strtoupper(bin2hex(random_bytes(4))),
                'status' => 'completed',
            ]);

                        // داخل دالة store بعد الـ Transaction الناجح:
            $receiver->notify(new MoneyReceived($sender->name, $request->amount));
            
            // اختيارياً: يمكنك تسجيل عملية أخرى للمستلم ليظهر لديه (+ المبلغ)
        });
// تأكد من التوجيه لصفحة التحويل وليس للوحة التحكم
    return redirect()->route('customer.transfer.index')
                     ->with('success', 'Le montant de ' . number_format($request->amount, 2) . ' MAD a été transféré avec succès.');
   }catch (\Exception $e) {
    // العودة مع رسالة الخطأ في حالة نقص الرصيد أو خطأ في رقم الهاتف
        return redirect()->back()
                         ->with('error', 'Échec du transfert : ' . $e->getMessage())
                         ->withInput();
}

}

public function searchUser(Request $request)
{
    // نستخدم first() لجلب المستخدم
    $user = \App\Models\User::where('phone', $request->phone)
                ->where('id', '!=', Auth::id()) // تجنب البحث عن نفسك
                ->first();
    
    if ($user) {
        return response()->json([
            'success' => true, // قمنا بتغيير status إلى success لتطابق الـ JS
            'name' => $user->name,
            'email' => $user->email
        ]);
    }
    
    return response()->json(['success' => false]);
}
}
