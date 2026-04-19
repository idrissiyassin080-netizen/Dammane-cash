<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    /**
     * عرض تذاكر المستخدم الحالي (جهة العميل)
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // الآن سيفهم VS Code أن $user لديه علاقة supportTickets
        $tickets = $user->supportTickets()->latest()->get();

    return view('tickets.index', compact('tickets'));
    }

    /**
 * عرض صفحة إنشاء تذكرة دعم جديدة (جهة الزبون)
 */
public function create()
{
   /** @var \App\Models\User $user */
    $user = Auth::user();

    $recentTickets = $user->supportTickets()->latest()->take(5)->get();

    return view('customer.tickets.create', compact('user', 'recentTickets'));
}
    
    public function store(Request $request) {
    $request->validate([
        'subject' => 'required|max:255',
        'message' => 'required',
    ]);

    SupportTicket::create([
        'user_id' => Auth::id(),
        'email' => $request->email ?? (Auth::check() ? Auth::user()->email : null),
        'subject' => $request->subject ?? 'Reclamation Compte Bloqué',
        'message' => $request->message,
    ]);

    return back()->with('success', 'Votre ticket a été envoyé avec succès, le support vous contactera bientôt');
}

/**
     * عرض جميع التذاكر للمدير (جهة Admin)
     */
    public function adminIndex(Request $request)
{
    $query = SupportTicket::with('user');

    // إذا اختار المدير حالة معينة (open أو closed)
    if ($request->has('status') && $request->status != '') {
        $query->where('status', $request->status);
    }

    // ترتيب التذاكر: الأحدث أولاً، ثم المفتوحة أولاً
    $tickets = $query->orderBy('status', 'desc') 
                     ->latest()
                     ->paginate(4);

    return view('admin.tickets.index', compact('tickets'));
}

    /**
     * إغلاق التذكرة بعد معالجتها من قبل المدير
     */
    public function close(SupportTicket $ticket)
    {
        $ticket->update(['status' => 'closed']);
        
        return back()->with('success', 'Le ticket a été fermé avec succès.');
    }
}
