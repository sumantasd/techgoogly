<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPermission
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->guest(route('login'));
        }

        if ($user->isAdmin()) {
            return $next($request);
        }

        $required = [];
        foreach ($permissions as $group) {
            foreach (explode(',', $group) as $perm) {
                $perm = trim($perm);
                if ($perm !== '') {
                    $required[] = $perm;
                }
            }
        }

        foreach ($required as $perm) {
            if ($user->hasPermission($perm)) {
                return $next($request);
            }
        }

        ActivityLog::record(
            'unauthorized_permission_access',
            'security',
            sprintf('User #%d denied access to %s (missing permission: %s)', $user->id, $request->path(), implode(',', $required)),
            $user,
            ['path' => $request->path(), 'required_permissions' => $required],
            $user->id
        );

        abort(403, 'Insufficient permissions to perform this action.');
    }
}
