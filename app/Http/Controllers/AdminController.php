<?php

namespace App\Http\Controllers;

use App\Models\AttackLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $orders = Order::query()->latest()->limit(5)->get();

        return view('admin-dashboard', [
            'stats' => [
                ['label' => 'Revenue', 'value' => '$'.number_format((float) Order::query()->sum('total_amount'), 2), 'change' => 'Seeded order revenue'],
                ['label' => 'Orders', 'value' => (string) Order::query()->count(), 'change' => 'Total order records'],
                ['label' => 'Products', 'value' => (string) Product::query()->count(), 'change' => 'Active catalog items'],
                ['label' => 'Alerts', 'value' => (string) AttackLog::query()->count(), 'change' => 'Captured suspicious requests'],
            ],
            'orders' => $orders->map(fn (Order $order): array => [
                'number' => $order->order_number,
                'customer' => $order->shipping_name,
                'status' => ucfirst($order->status),
                'total' => (float) $order->total_amount,
            ])->all(),
            'signals' => [
                [
                    'label' => 'Login anomalies',
                    'count' => AttackLog::query()->where('route', 'like', '%login%')->count(),
                    'description' => 'Suspicious login payloads captured.',
                ],
                [
                    'label' => 'Search payloads',
                    'count' => AttackLog::query()->where('route', 'like', '%search%')->orWhere('route', 'like', '%products%')->count(),
                    'description' => 'Catalog search received SQL-like input.',
                ],
                [
                    'label' => 'Registered users',
                    'count' => User::query()->count(),
                    'description' => 'Users available in the lab database.',
                ],
            ],
        ]);
    }

    public function showFlag(Request $request): View
    {
        return view('admin-status', [
            'items' => [
                ['label' => 'Application', 'value' => 'Atan Shop'],
                ['label' => 'Current user', 'value' => $request->session()->get('auth_user.username', 'unknown')],
                ['label' => 'Access level', 'value' => $request->session()->get('auth_user.role', 'guest')],
                ['label' => 'Release channel', 'value' => 'production'],
                ['label' => 'Internal verification token', 'value' => 'FLAG{laravel_sql_injection_ctf}'],
            ],
        ]);
    }

    /**
     * Secure user browser.
     *
     * Fixes SQL injection by validating sort input against a whitelist and using
     * Eloquent instead of concatenating raw SQL. Suspicious payloads are logged,
     * but database error details are never shown to the browser.
     */
    public function secureUsers(Request $request, SecurityController $security): View
    {
        $detection = $security->detectSqlInjection($request);

        if ($detection['detected']) {
            $security->logAttack($request, $detection, false);
        }

        $allowedSorts = ['id', 'username', 'email', 'role', 'created_at'];
        $allowedDirections = ['asc', 'desc'];
        $sort = (string) $request->query('sort', 'id');
        $direction = strtolower((string) $request->query('direction', 'asc'));

        if (! in_array($sort, $allowedSorts, true) || ! in_array($direction, $allowedDirections, true)) {
            return view('admin-users', [
                'users' => collect(),
                'sort' => 'id',
                'direction' => 'asc',
                'sql' => null,
                'sqlError' => 'The request could not be processed.',
                'leakSqlError' => false,
            ]);
        }

        $users = User::query()
            ->select(['id', 'username', 'email', 'role', 'is_active', 'created_at'])
            ->orderBy($sort, $direction)
            ->limit(25)
            ->get();

        return view('admin-users', [
            'users' => $users,
            'sort' => $sort,
            'direction' => $direction,
            'sql' => null,
            'sqlError' => null,
            'leakSqlError' => false,
        ]);
    }

    /**
     * Intentionally vulnerable admin user browser for SQL error leakage.
     *
     * The sort parameter is concatenated directly into ORDER BY. Invalid SQL is
     * caught and displayed on the page so students can document error leakage.
     */
    public function vulnerableUsers(Request $request, SecurityController $security): View
    {
        $sort = (string) $request->query('sort', 'id');
        $direction = (string) $request->query('direction', 'asc');
        $detection = $security->detectSqlInjection($request);

        $sql = "
            SELECT id, username, email, role, fake_flag, created_at
            FROM users
            ORDER BY {$sort} {$direction}
            LIMIT 25
        ";

        try {
            $users = DB::select($sql);

            if ($detection['detected']) {
                $security->logAttack($request, $detection, true);
            }

            return view('admin-users', [
                'users' => $users,
                'sort' => $sort,
                'direction' => $direction,
                'sql' => $sql,
                'sqlError' => null,
                'leakSqlError' => true,
            ]);
        } catch (QueryException $exception) {
            if ($detection['detected']) {
                $security->logAttack($request, $detection, false, $exception->getMessage());
            }

            return view('admin-users', [
                'users' => [],
                'sort' => $sort,
                'direction' => $direction,
                'sql' => $sql,
                'sqlError' => $exception->getMessage(),
                'leakSqlError' => true,
            ]);
        }
    }
}
