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
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        if (!empty($roles) && !in_array($user->peran, $roles, true)) {
            if ($request->expectsJson()) {
                abort(403, 'Anda tidak memiliki hak akses untuk tindakan ini.');
            }

            return redirect()->route('dashboard')
                ->with('error', 'Anda tidak memiliki hak akses ke halaman atau tindakan tersebut.');
        }

        return $next($request);
    }
}
