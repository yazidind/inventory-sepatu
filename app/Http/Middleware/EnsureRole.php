<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $userRole = $user->role ?? 'customer';

        if (! in_array($userRole, $roles, true)) {
            if ($userRole === 'customer') {
                return redirect()->route('ecommerce.index')
                    ->withErrors(['access' => 'Akses Ditolak: Halaman Internal Staff hanya dapat diakses oleh Admin/Staff. Anda telah diarahkan ke Halaman E-Commerce Customer.']);
            }

            return redirect()->route('inventory.index')
                ->withErrors(['access' => 'Akses Ditolak: Halaman Customer hanya dapat diakses oleh pengguna bertipe Customer. Anda telah diarahkan ke Halaman Inventori Staff.']);
        }

        return $next($request);
    }
}
