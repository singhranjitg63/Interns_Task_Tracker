<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    // restrict a route group to one or more roles, e.g. middleware('role:team_lead')
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        $allowed = collect($roles)->contains(function (string $role) use ($user): bool {
            return match ($role) {
                Role::TEAM_LEAD => $user->isTeamLead(),
                Role::INTERN => $user->isIntern(),
                default => false,
            };
        });

        abort_unless($allowed, 403, 'You are not authorized to access this page.');

        return $next($request);
    }
}