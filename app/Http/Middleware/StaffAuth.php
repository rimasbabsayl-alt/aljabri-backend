<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json(['message' => 'غير مصرح لك بالوصول. يرجى تسجيل الدخول.'], 401);
        }

        $hashed = hash('sha256', $token);
        $user = User::where('api_token', $hashed)->first();

        if (! $user) {
            return response()->json(['message' => 'انتهت الجلسة أو التوكن غير صالح.'], 401);
        }

        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
