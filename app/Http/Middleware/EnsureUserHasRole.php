<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->guest(route('login'));
        }

        if (!$user->isActiveAccount()) {
            ActivityLog::record('blocked_inactive_account', 'auth', 'Inactive or suspended account attempted access: ' . $request->path(), $user, [], $user->id);
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Your account is currently inactive or suspended. Please contact Tech Googly Support.',
            ]);
        }

        $allowed = [];
        foreach ($roles as $roleGroup) {
            foreach (explode(',', $roleGroup) as $r) {
                $r = trim($r);
                if ($r !== '') {
                    $allowed[] = $r;
                }
            }
        }

        if (!empty($allowed) && !$user->hasRole($allowed)) {
            ActivityLog::record(
                'unauthorized_role_access',
                'security',
                sprintf('User #%d attempted unauthorized access to %s (required: %s)', $user->id, $request->path(), implode(',', $allowed)),
                $user,
                ['path' => $request->path(), 'required_roles' => $allowed],
                $user->id
            );

            abort(403, 'You do not have permission to access this area.');
        }

        return $next($request);
    }
}
