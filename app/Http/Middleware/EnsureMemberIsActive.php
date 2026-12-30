<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Logs a member out when an administrator has suspended the account.
 */
class EnsureMemberIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('member')->user()?->isActive()) {
            Auth::guard('member')->logout();
            $request->session()->invalidate();

            return redirect()->route('member.login')->with('error', 'Hesabınız aktif değil. Lütfen bizimle iletişime geçin.');
        }

        return $next($request);
    }
}
