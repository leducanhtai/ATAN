<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('login');
    }

    /**
     * Intentionally vulnerable login for the CTF.
     *
     * Dangerous query shape:
     * SELECT * FROM users
     * WHERE username = '$username '
     *    OR username = '$username'
     *    OR email = '$username'
     *   AND password = '$password'
     *
     * Payload "admin' -- " comments out the password condition in MySQL, so the
     * first admin row is returned without knowing the password.
     */
    public function vulnerableLogin(Request $request, SecurityController $security): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['nullable', 'string'],
        ]);

        $username = (string) $request->input('username');
        $password = (string) $request->input('password', '');

        $sql = "SELECT * FROM users WHERE username = '{$username} ' OR username = '{$username}' OR email = '{$username}' AND password = '{$password}' LIMIT 1";
        $detection = $security->detectSqlInjection($request);

        try {
            $rows = DB::select($sql);
            $user = $rows[0] ?? null;

            if ($user === null) {
                return back()->withErrors(['username' => 'Invalid username or password.'])->withInput();
            }

            $this->loginSession($request, (array) $user, 'vulnerable');

            if ($detection['detected']) {
                $security->logAttack($request, $detection, true);
            }

            return redirect()->route(($user->role ?? 'user') === 'admin' ? 'admin.dashboard' : 'products');
        } catch (Throwable $exception) {
            if ($detection['detected']) {
                $security->logAttack($request, $detection, false, $exception->getMessage());
            }

            return back()->withErrors(['username' => 'SQL error: '.$exception->getMessage()])->withInput();
        }
    }

    /**
     * Secure login using validation, Eloquent lookup, and Hash::check.
     */
    public function secureLogin(Request $request, SecurityController $security): RedirectResponse
    {
        $validated = $security->validateInput($request, [
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $user = User::query()
            ->where('username', $validated['username'])
            ->where('is_active', true)
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()->withErrors(['username' => 'Invalid username or password.'])->withInput();
        }

        $this->loginSession($request, $user->toArray(), 'secure');

        return redirect()->route($user->role === 'admin' ? 'admin.dashboard' : 'products');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('auth_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function loginSession(Request $request, array $user, string $mode): void
    {
        $request->session()->regenerate();
        $request->session()->put('auth_user', [
            'id' => $user['id'],
            'username' => $user['username'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'mode' => $mode,
        ]);
    }
}
