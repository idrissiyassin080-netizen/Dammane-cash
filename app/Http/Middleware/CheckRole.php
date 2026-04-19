<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // التحقق مما إذا كان المستخدم مسجلاً ومسموحاً له بالدخول بناءً على دوره
        if (!Auth::check() || Auth::user()->role !== $role) {
            // توجيه المستخدم لصفحة تسجيل الدخول إذا لم تكن لديه الصلاحية
            return redirect('/login')->with('error', 'ليس لديك صلاحية الوصول لهذه الصفحة.');
        }
        return $next($request);
    }
}
