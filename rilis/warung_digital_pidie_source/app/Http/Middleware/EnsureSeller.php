<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSeller
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user?->role === 'buyer') {
            return redirect()->route('dashboard')
                ->withErrors(['access' => 'Halaman ini hanya tersedia untuk akun penjual.']);
        }

        abort_unless($user?->role === 'seller', 403);

        return $next($request);
    }
}
