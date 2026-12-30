<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if (! $user) {
            return $request->expectsJson()
                ? response()->json(['message' => 'ورود به حساب کاربری لازم است.'], 401)
                : redirect()->guest(route('login'))->with('info', 'برای ادامه وارد حساب کاربری شوید.');
        }

        // Admins may enter every panel; applicants with a profile may enter to see their pending state.
        foreach ($roles as $role) {
            $ownsProfile = ($role === 'cook' && $user->cookProfile()->exists()) || ($role === 'courier' && $user->courierProfile()->exists());
            if ($user->hasRole($role) || $user->isAdmin() || $ownsProfile) {
                return $next($request);
            }
        }

        // Signed-in customers heading for a panel they have not applied for are sent to the application form.
        if ($roles === ['cook']) {
            return redirect()->route('become-cook')->with('info', 'برای دسترسی به پنل آشپز، ابتدا درخواست خود را ثبت کنید.');
        }
        if ($roles === ['courier']) {
            return redirect()->route('become-courier')->with('info', 'برای دسترسی به پنل پیک، ابتدا درخواست خود را ثبت کنید.');
        }

        abort(403, 'شما به این بخش دسترسی ندارید.');
    }
}
