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

        $normalize = static function (string $role): string {
            return match (strtolower(trim($role))) {
                'admin', 'administrator' => 'admin',
                'pengunjung', 'visitor', 'guest' => 'pengunjung',
                default => strtolower(trim($role)),
            };
        };

        $actualRole = $user->normalizedRole();
        $allowedRoles = array_map($normalize, $roles);

        if (! in_array($actualRole, $allowedRoles, true)) {
            if ($actualRole === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }

            if ($actualRole === 'pengunjung') {
                return redirect()->route('visitor.dashboard')
                    ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }

            abort(403, 'Role akun tidak dikenali.');
        }

        return $next($request);
    }
}
