<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        if (!$user instanceof User || !$user->is_active || !$user->isAdmin()) {
            abort(403, 'Only Admin is allowed to perform this action.');
        }

        return $next($request);
    }
}