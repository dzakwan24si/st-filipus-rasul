<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserPermission
{
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan. Hubungi Super Admin.',
            ]);
        }

        if ($permission !== null) {
            $allowed = match ($permission) {
                'umat' => $user->canManageUmat(),
                'kas' => $user->canManageKas(),
                'cms' => $user->canManageCms(),
                'users' => $user->canManageUsers(),
                default => false,
            };

            abort_unless($allowed, 403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}
