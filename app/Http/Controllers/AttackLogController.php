<?php

namespace App\Http\Controllers;

use App\Models\AttackLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttackLogController extends Controller
{
    public function index(): View
    {
        $logs = AttackLog::query()
            ->latest()
            ->limit(100)
            ->get()
            ->map(fn (AttackLog $log): array => [
                'time' => $log->created_at?->format('Y-m-d H:i') ?? '',
                'route' => trim($log->method.' '.$log->route),
                'payload' => $log->payload ?? '',
                'patterns' => $log->detected_patterns ?? [],
                'severity' => $log->severity,
                'sql_error' => $log->sql_error,
                'successful' => $log->is_successful,
                'detection_reason' => $log->detection_reason,
            ])
            ->all();

        return view('attack-logs', ['logs' => $logs]);
    }

    public function store(Request $request, SecurityController $security): JsonResponse
    {
        $validated = $request->validate([
            'payload' => ['required', 'string'],
            'route' => ['nullable', 'string', 'max:255'],
            'detection_reason' => ['nullable', 'string', 'max:1000'],
            'severity' => ['nullable', 'in:low,medium,high,critical'],
            'is_successful' => ['nullable', 'boolean'],
        ]);

        $detection = $security->detectSqlInjection($request);
        $log = AttackLog::create([
            'user_id' => $request->session()->get('auth_user.id'),
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'route' => $validated['route'] ?? '/'.ltrim($request->path(), '/'),
            'method' => $request->method(),
            'payload' => $validated['payload'],
            'detection_reason' => $validated['detection_reason'] ?? $detection['reason'],
            'detected_patterns' => $detection['patterns'],
            'severity' => $validated['severity'] ?? $detection['severity'],
            'sql_error' => null,
            'is_successful' => (bool) ($validated['is_successful'] ?? false),
        ]);

        return response()->json([
            'message' => 'Attack log stored.',
            'id' => $log->id,
        ], 201);
    }
}
