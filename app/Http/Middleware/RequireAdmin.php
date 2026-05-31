<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireAdmin
{
    /**
     * Allow only authenticated admin sessions into protected admin pages.
     */
    public function handle(Request $request, Closure $next): Response|RedirectResponse
    {
        $user = $request->session()->get('auth_user');

        if (! is_array($user)) {
            return redirect()
                ->route('login')
                ->withErrors(['username' => 'Please login before accessing the admin area.']);
        }

        if (($user['role'] ?? null) !== 'admin') {
            abort(403, 'Admin access required.');
        }

        return $next($request);
    }
}
