<?php

namespace App\Http\Controllers;

use App\Models\AttackLog;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SecurityController extends Controller
{
    /**
     * Detect common SQL injection indicators in all user-controlled input.
     */
    public function detectSqlInjection(Request $request): array
    {
        $payload = $this->flattenPayload($request);
        $patterns = [
            'single_quote' => "/'/",
            'dash' => '/-/',
            'dash_comment' => '/--/',
            'or_true' => '/\bOR\s+1\s*=\s*1\b/i',
            'union_select' => '/\bUNION\s+SELECT\b/i',
            'drop_table' => '/\bDROP\s+TABLE\b/i',
        ];

        $matches = [];

        foreach ($patterns as $name => $pattern) {
            if (preg_match($pattern, $payload) === 1) {
                $matches[] = $name;
            }
        }

        return [
            'detected' => $matches !== [],
            'payload' => $payload,
            'patterns' => $matches,
            'reason' => $matches === []
                ? 'No SQL injection indicators detected.'
                : 'Suspicious SQL tokens detected: '.implode(', ', $matches).'.',
            'severity' => $this->severityFor($matches),
        ];
    }

    /**
     * Store suspicious request evidence in attack_logs.
     */
    public function logAttack(Request $request, array $detection, bool $successful = false, ?string $sqlError = null): AttackLog
    {
        return AttackLog::create([
            'user_id' => $request->session()->get('auth_user.id'),
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'route' => '/'.ltrim($request->path(), '/'),
            'method' => $request->method(),
            'payload' => $detection['payload'] ?? $this->flattenPayload($request),
            'detection_reason' => $detection['reason'] ?? 'Manual attack log entry.',
            'detected_patterns' => $detection['patterns'] ?? [],
            'severity' => $detection['severity'] ?? 'low',
            'sql_error' => $sqlError,
            'is_successful' => $successful,
        ]);
    }

    /**
     * Central validation helper used by secure endpoints.
     *
     * This intentionally rejects suspicious SQL tokens before the request reaches
     * database code. Secure controllers still use bindings/Eloquent after this.
     *
     * @throws ValidationException
     */
    public function validateInput(Request $request, array $rules): array
    {
        $validator = Validator::make($request->all(), $rules);
        $validated = $validator->validate();
        $detection = $this->detectSqlInjection($request);

        if ($detection['detected']) {
            $this->logAttack($request, $detection, false);

            throw ValidationException::withMessages([
                'input' => $detection['reason'],
            ]);
        }

        return $validated;
    }

    private function flattenPayload(Request $request): string
    {
        $input = Arr::dot($request->except(['_token', '_method']));

        return collect($input)
            ->map(fn (mixed $value, string $key): string => $key.'='.(is_scalar($value) ? (string) $value : json_encode($value)))
            ->implode('&');
    }

    private function severityFor(array $matches): string
    {
        if (array_intersect($matches, ['drop_table', 'union_select']) !== []) {
            return 'critical';
        }

        if (array_intersect($matches, ['or_true', 'dash_comment']) !== []) {
            return 'high';
        }

        return $matches === [] ? 'low' : 'medium';
    }
}
