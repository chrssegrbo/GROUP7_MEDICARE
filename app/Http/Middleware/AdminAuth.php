<?php

namespace App\Http\Middleware;

use App\Models\AdminUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = $request->session()->get('admin_user_id');
        if (! $adminId) {
            return redirect()->route('admin.login');
        }

        $admin = AdminUser::query()->find($adminId);
        if (! $admin) {
            $request->session()->forget('admin_user_id');
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
