<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chặn truy cập theo vai trò.
 * Dùng: ->middleware('role:admin') hoặc ->middleware('role:instructor,admin')
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        abort_unless($user->hasRole(...$roles), 403, 'Bạn không có quyền truy cập trang này.');

        return $next($request);
    }
}
