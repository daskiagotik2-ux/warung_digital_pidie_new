<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user?->role !== 'admin') {
            if ($user?->role === 'seller') {
                return redirect()->route('seller.dashboard')
                    ->with('info', 'Bagian tersebut hanya dapat diakses oleh administrator.');
            }

            if ($user?->role === 'buyer') {
                return redirect()->route('dashboard')
                    ->with('info', 'Bagian tersebut hanya dapat diakses oleh administrator.');
            }

            abort(403);
        }

        return $next($request);
    }
}
