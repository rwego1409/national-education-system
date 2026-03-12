<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ScopeMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        $scope = DB::table('user_scopes')->where('user_id', $user->id)->first();

        $request->attributes->set('user_scope', $scope ? (array) $scope : [
            'region_id' => null,
            'district_id' => null,
            'ward_id' => null,
            'school_id' => null,
        ]);

        return $next($request);
    }
}
