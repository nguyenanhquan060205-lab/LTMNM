<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && in_array(auth()->user()->role, ['admin', 'editor'])) {
            return $next($request);
        }

        // Nếu không phải admin/editor thì đá về trang chủ
        return redirect('/')->with('error', 'Bạn không có quyền truy cập trang quản trị!');
    }
}
