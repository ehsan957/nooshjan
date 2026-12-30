<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCookApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user->isAdmin() && ! $user->cookProfile) {
            return $next($request);
        }

        $profile = $user->cookProfile;

        if (! $profile) {
            return redirect()->route('become-cook')->with('info', 'برای دسترسی به پنل آشپز، ابتدا درخواست خود را ثبت کنید.');
        }

        if ($profile->status !== 'approved') {
            return redirect()->route('cook.pending');
        }

        return $next($request);
    }
}
