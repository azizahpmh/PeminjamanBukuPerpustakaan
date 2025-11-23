<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutoLoginFromCookie
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            $cookie = $request->cookie('librarium_autologin');
            if ($cookie) {
                $parts = explode('|', $cookie);
                if (count($parts) === 2) {
                    [$userId, $hash] = $parts;
                    $user = User::find($userId);
                    if ($user && $user->remember_token) {
                        $expected = hash('sha256', $user->remember_token);
                        if (hash_equals($expected, $hash)) {
                            Auth::login($user);
                        }
                    }
                }
            }
        }

        return $next($request);
    }
}
