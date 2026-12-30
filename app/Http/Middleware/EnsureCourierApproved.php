<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCourierApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $profile = $request->user()?->courierProfile;

        if (! $profile) {
            return redirect()->route('become-courier')->with('info', 'برای دسترسی به پنل پیک، ابتدا درخواست خود را ثبت کنید.');
        }

        if ($profile->status !== 'approved') {
            return redirect()->route('courier.pending');
        }

        return $next($request);
    }
}
