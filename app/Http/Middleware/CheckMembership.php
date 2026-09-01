<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMembership
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $membership = $user->groupMembers()->where('group_id', defaultGroupId())->first();

        if (! $membership) {
            return $next($request);
        }

        if ($membership->status === 'pending') {
            if (! $request->routeIs('membership.pending', 'logout', 'language.switch')) {
                return redirect()->route('membership.pending');
            }
        }

        return $next($request);
    }
}
