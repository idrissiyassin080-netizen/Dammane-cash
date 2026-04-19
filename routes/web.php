<?php

use App\Http\Controllers\AdminController;

use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return view('welcome');
});
// مسارات الزبون مع إضافة Prefix و Name
Route::middleware(['auth', 'role:customer','checkUserStatus'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/transfer', [TransferController::class, 'index'])->name('transfer.index');
    Route::post('/transfer', [TransferController::class, 'store'])->name('transfer.store');
    Route::get('/bills', [BillController::class, 'index'])->name('bills.index');
    Route::post('/bills', [BillController::class, 'store'])->name('bills.store');
    Route::get('/bills/search', [BillController::class, 'searchByReference'])->name('bills.search');
    Route::get('/transaction',[TransactionController::class,'index'])->name('transactions.index');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

Route::get('/my-tickets', [SupportTicketController::class, 'index'])->name('tickets.index');

Route::get('/search-user', [TransferController::class, 'searchUser'])->name('searchUser');

// رابط إرسال تذكرة جديدة (الذي استخدمناه في الـ Modal)
  

    Route::get('/support/create', [SupportTicketController::class, 'create'])->name('tickets.create');
    

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});


// مسارات المدير
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // أضف هذا المسار لإصلاح الخطأ في الصورة الثانية
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
     Route::get('/admin/stats', [AdminController::class, 'stats'])->name('admin.stats');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions.index');
    Route::get('/bills-reports', [AdminController::class, 'billsReports'])->name('bills.reports');

    // ... المسارات السابقة
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}/update', [AdminController::class, 'updateUser'])->name('users.update');
    Route::patch('/users/{user}/block', [AdminController::class, 'blockUser'])->name('users.block');
    Route::get('/export-pdf', [AdminController::class, 'exportTransactionsPDF'])->name('export.pdf');

    Route::get('/admin/deposit', [AdminController::class, 'showDepositForm'])->name('deposit.index');
Route::post('/admin/deposit', [AdminController::class, 'deposit'])->name('deposit.store');

Route::get('/admin/search-user', [AdminController::class, 'searchUser'])->name('user.search');


// رابط لعرض جميع التذاكر للمدير
    Route::get('/tickets', [SupportTicketController::class, 'adminIndex'])->name('tickets.index');
    
    // رابط لتغيير حالة التذكرة (إغلاق التذكرة بعد حلها)
    Route::patch('/tickets/{ticket}/close', [SupportTicketController::class, 'close'])->name('tickets.close');

    Route::get('/users/{user}', [AdminController::class, 'showUser'])->name('users.show');
});


Route::middleware('guest')->group(function () {
    Route::get('/login', function() { return view('auth.login'); })->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
    
    Route::get('/register', function() { return view('auth.register'); })->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

// مسار عام لا يحتاج تسجيل دخول
Route::get('/account/suspended', function () {
    return view('auth.suspended');
})->name('account.suspended');

  Route::post('/tickets', [SupportTicketController::class, 'store'])->name('tickets.store');

// تسجيل الخروج
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');