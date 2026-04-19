<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BillController extends Controller
{
    /**
     * عرض قائمة الفواتير الخاصة بالمستخدم
     */
   public function index()
    {
        /** @var \App\Models\User $user */
            $user = Auth::user();

            $bills = $user->bills()->latest()->get();
        
        return view('customer.bills.index', compact('bills'));
    }

    /**
     * معالجة عملية دفع فاتورة جديدة
     */
    

public function store(Request $request)
{
    $request->validate([
        'bill_type' => 'required|string',
        'amount' => 'required|numeric|min:1',
        'reference' => 'required|string|unique:bills,reference',
    ]);

    $user = Auth::user();
    $wallet = $user->wallet;

    if (!$wallet) {
        return back()->with('error','Votre portefeuille n\'a pas été trouvé');
    }

    if ($wallet->balance < $request->amount) {
        return back()->with('error', 'Solde insuffisant pour effectuer cette opération');
    }

    try {
        DB::transaction(function () use ($user, $wallet, $request) {

            // خصم الرصيد
            $wallet->decrement('balance', $request->amount);

            // إنشاء الفاتورة
            /** @var \App\Models\User $user */
                $user = Auth::user();
            $user->bills()->create([
                'bill_type' => $request->bill_type,
                'amount' => $request->amount,
                'reference' => $request->reference,
                'status' => 'paid',
            ]);

            // إنشاء Transaction
            Transaction::create([
                'sender_id' => $user->id,
                'receiver_id' => null,
                'type' => 'payment',  // أو bill_payment
                'amount' => $request->amount,
                'status' => 'completed',
                'description' => "Paiement de facture" . $request->bill_type,
                'reference' => 'BILL-' . strtoupper(bin2hex(random_bytes(4))),
            ]);
        });

        return redirect()->route('customer.bills.index')
                         ->with('success', 'Félicitations ! Votre paiement a été effectué avec succès.');

    } catch (\Exception $e) {
        return redirect()->back()
                         ->withErrors(['error' => 'Erreur : ' . $e->getMessage()])
                         ->withInput();
    }
}

}
