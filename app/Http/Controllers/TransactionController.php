<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. نبدأ بإنشاء Query تجلب العمليات التي يكون فيها المستخدم مرسلاً أو مستقبلاً
        $query = Transaction::where(function($q) use ($user) {
            $q->where('sender_id', $user->id)
              ->orWhere('receiver_id', $user->id);
        });

        // 2. الفلترة حسب نوع العملية (تحويل، دفع فواتير، سحب، إيداع)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // 3. الفلترة حسب التاريخ (مثلاً عمليات آخر 7 أيام أو شهر)
        if ($request->filled('period')) {
            match($request->period) {
                'today' => $query->whereDate('created_at', Carbon::today()),
                'week' => $query->where('created_at', '>=', Carbon::now()->subDays(7)),
                'month' => $query->where('created_at', '>=', Carbon::now()->subMonth()),
                default => null
            };
        }

        // 4. ترتيب العمليات من الأحدث إلى الأقدم مع تقسيم الصفحات (Pagination)
        // نستخدم 10 عمليات في كل صفحة لضمان سرعة التحميل
        $transactions = $query->latest()->paginate(7)->withQueryString();

        return view('customer.transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($reference)
    {
        // نتحقق أن العملية تخص المستخدم الحالي لضمان الأمان
        $transaction = Transaction::where('reference', $reference)
            ->where(function($q) {
                $q->where('sender_id', $userId = Auth::id())
                  ->orWhere('receiver_id',$userId = Auth::id());
            })
            ->firstOrFail();

        return view('customer.transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
