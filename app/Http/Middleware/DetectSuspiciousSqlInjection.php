<?php

namespace App\Http\Middleware;

use App\Http\Controllers\SecurityController;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DetectSuspiciousSqlInjection
{
    /**
     * Middleware-like detection layer.
     *
     * The request is still allowed through because this is a vulnerable CTF lab.
     * The detection evidence is stored so students can analyze payloads later.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $security = app(SecurityController::class);
        $detection = $security->detectSqlInjection($request);

        if ($detection['detected']) {
            $security->logAttack($request, $detection, false);
        }

        return $next($request);
    }
}
