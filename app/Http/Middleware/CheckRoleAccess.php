<?php

namespace App\Http\Middleware;

use App\Enums\User\UserRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRoleAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->is_banned) {
            Auth::logout();
            return redirect()->route('login')->withErrors(['phone' => 'حساب کاربری شما مسدود شده است']);
        }

        $hasAllowedRole = false;
        foreach (UserRole::cases() as $role) {
            if ($user->hasRole($role)) {
                $hasAllowedRole = true;
                break;
            }
        }

        if (!$hasAllowedRole) {
            Auth::logout();
            return redirect()->route('login')->withErrors(['phone' => 'شما دسترسی لازم برای ورود به سیستم را ندارید']);
        }

        return $next($request);
    }
}
