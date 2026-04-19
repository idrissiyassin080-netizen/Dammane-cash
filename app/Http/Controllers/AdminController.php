<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // 1. إحصائيات سريعة
        $totalUsers = User::where('role', 'customer')->count();
        $totalBalance = Wallet::sum('balance'); // إجمالي الأموال الموجودة في النظام
        $totalTransactions = Transaction::count();
        
        // 2. آخر 10 عمليات في النظام بالكامل لمراقبة التحركات
        $latestTransactions = Transaction::with(['sender', 'receiver'])
                                ->latest()
                                ->take(10)
                                ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 
            'totalBalance', 
            'totalTransactions', 
            'latestTransactions'
        ));
    }

    // عرض قائمة المستخدمين والتحكم في حساباتهم
    public function users()
    {
        $users = User::where('role', 'customer')->with('wallet')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    // ميزة إضافية: تجميد حساب مستخدم في حال وجود نشاط مشبوه
    public function toggleStatus(User $user)
    {
        // يمكنك إضافة عمود 'is_active' في جدول users لاحقاً
        // $user->update(['is_active' => !$user->is_active]);
        return back()->with('success','Le statut de l\'utilisateur a été mis à jour avec succès');
    }

        public function transactions() {
        $transactions = \App\Models\Transaction::latest()->paginate(6);
        return view('admin.transactions.index', compact('transactions'));
    }

    public function billsReports() {
        $bills = \App\Models\Bill::with('user')->latest()->paginate(5);
        return view('admin.bills.reports', compact('bills'));
    }

    // دالة عرض صفحة التعديل
public function editUser(User $user) {
    return view('admin.users.edit', compact('user'));
}

// دالة تحديث البيانات
public function updateUser(Request $request, User $user) {
    $user->update($request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'phone' => 'required',
    ]));
    return redirect()->route('admin.users.index')->with('success', 'Les données ont été mises à jour avec succès');
}

// دالة الحظر (تغيير الحالة)
public function blockUser(User $user) {
   // تغيير الحالة بدلاً من الحذف لتجنب خطأ الـ Foreign Key
    $user->update([
        'status' => $user->status === 'active' ? 'blocked' : 'active'
    ]);

    return back()->with('success', 'Le statut de l\'utilisateur a été mis à jour avec succès');
}

public function showUser(User $user)
{
    // جلب المحفظة
    $user->load('wallet');

    // جلب آخر 10 عمليات (إرسال واستقبال) باستخدام الدالة التي أنشأتها
    $transactions = $user->allTransactions()->limit(10)->get();

    return view('admin.users.show', compact('user', 'transactions'));
}
public function exportTransactionsPDF()
{
    $transactions = \App\Models\Transaction::with('user')->latest()->get();
    
    // تحميل واجهة مخصصة للـ PDF
    $pdf = Pdf::loadView('admin.reports.transactions_pdf', compact('transactions'))
              ->setPaper('a4', 'portrait');

    return $pdf->download('DamanLink_Transactions_Report.pdf');
}

public function deposit(Request $request) {
    $request->validate([
        'phone' => 'required|exists:users,phone',
        'amount' => 'required|numeric|min:10',
    ],[
        // هذه هي الرسالة التي ستظهر في الـ Blade فوق
        'phone.exists' =>'Désolé, cette personne n\'existe pas dans le système ou le numéro de téléphone est incorrect',
        'phone.required' => 'Veuillez saisir le numéro de téléphone d\'abord',
        'amount.min' =>'Le montant du dépôt doit être d\'au moins 10 dirhams',
    ]);

    $receiver = \App\Models\User::where('phone', $request->phone)->first();
    $admin = Auth::user();// الأدمن هو المرسل هنا

    if ($receiver->status === 'blocked') {
        return back()->with('error', 'Opération refusée : Ce compte est actuellement bloqué pour sécurité.');
    }

    try {
        // dd($receiver->wallet);
        $transaction = DB::transaction(function () use ($admin, $receiver, $request) {
    
    // ✅ تأكد من وجود wallet
    $wallet = $receiver->wallet;

    if (!$wallet) {
        $wallet = \App\Models\Wallet::create([
            'user_id' => $receiver->id,
            'balance' => 0
        ]);
    }

    // ✅ زيادة الرصيد
    $wallet->increment('balance', $request->amount);

    // ✅ تسجيل العملية
    return \App\Models\Transaction::create([
        'sender_id'   => $admin->id,
        'receiver_id' => $receiver->id,
        'type'        => 'deposit',
        'amount'      => $request->amount,
        'reference'   => 'DEP-' . strtoupper(bin2hex(random_bytes(4))),
        'status'      => 'completed',
        'description' => 'Dépôt en espèces via l\agence',
        'fee'         => 0
    ]);
});

        // 3. إرسال الإشعار للزبون
        $receiver->notify(new \App\Notifications\MoneyReceived($admin->name, $request->amount));

        // 4. تحميل الوصل
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.receipt', compact('transaction'));
        return $pdf->download('Receipt-' . $transaction->reference . '.pdf');

        return redirect()->route('admin.deposit.index');

    } catch (\Exception $e) {
        return back()->with('error', 'opération a échoué: ' . $e->getMessage());
    }
}

    public function searchUser(Request $request)
{
    $user = \App\Models\User::where('phone', $request->phone)->first();
    
    if ($user) {
        return response()->json([
            'status' => 'found',
            'name' => $user->name,
            'email' => $user->email
        ]);
    }
    
    return response()->json(['status' => 'not_found']);
}

    public function showDepositForm()
{
    // تأكد أن هذا هو المسار الصحيح لملف الـ blade الذي أنشأناه
    return view('admin.deposit'); 
}
}
